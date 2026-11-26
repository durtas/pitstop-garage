<?php

namespace backend\modules\api\controllers;

use common\models\CarrinhoLinha;
use common\models\Encomenda;
use common\models\EncomendaLinha;
use Yii;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\UnprocessableEntityHttpException;

class EncomendaController extends ApiAutenticadoController
{
    protected function verbs()
    {
        return [
            'index' => ['GET'],
            'view' => ['GET'],
            'create' => ['POST'],
            'cancelar' => ['POST'],
        ];
    }

    public function actionIndex()
    {
        return Encomenda::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['data' => SORT_DESC])
            ->all();
    }

    public function actionView($id)
    {
        return $this->encontrarDoCliente($id)->toArray([], ['linhas']);
    }

    // cria a encomenda com o que está no carrinho e esvazia-o
    public function actionCreate()
    {
        $userId = Yii::$app->user->id;
        $linhasCarrinho = CarrinhoLinha::find()->with('peca')->where(['user_id' => $userId])->all();
        if (empty($linhasCarrinho)) {
            throw new UnprocessableEntityHttpException('O carrinho está vazio.');
        }

        $encomenda = new Encomenda();
        $encomenda->load(Yii::$app->request->post(), '');
        $encomenda->user_id = $userId;
        $encomenda->data = date('Y-m-d H:i:s');
        $encomenda->estado = 'pendente';
        $encomenda->portes = Encomenda::PORTES;
        if (!$encomenda->validate()) {
            return $encomenda; // 422 com os erros (morada, código postal, pagamento...)
        }

        $transacao = Yii::$app->db->beginTransaction();
        try {
            $encomenda->save(false);
            $total = 0;
            foreach ($linhasCarrinho as $linhaCarrinho) {
                $peca = $linhaCarrinho->peca;
                if ($linhaCarrinho->quantidade > $peca->stock) {
                    throw new UnprocessableEntityHttpException('Já não há stock suficiente de: ' . $peca->nome);
                }
                $linha = new EncomendaLinha();
                $linha->encomenda_id = $encomenda->id;
                $linha->peca_id = $peca->id;
                $linha->quantidade = $linhaCarrinho->quantidade;
                $linha->preco_unitario = $peca->preco;
                $linha->save(false);

                $peca->updateCounters(['stock' => -$linhaCarrinho->quantidade]);
                $total += $linhaCarrinho->quantidade * $peca->preco;
            }
            $encomenda->total = round($total + Encomenda::PORTES, 2);
            $encomenda->save(false);
            CarrinhoLinha::deleteAll(['user_id' => $userId]);
            $transacao->commit();
        } catch (\Throwable $e) {
            $transacao->rollBack();
            throw $e;
        }

        Yii::$app->response->statusCode = 201;
        return $encomenda->toArray([], ['linhas']);
    }

    // só se pode cancelar enquanto está pendente; o stock volta para as peças
    public function actionCancelar($id)
    {
        $encomenda = $this->encontrarDoCliente($id);
        if ($encomenda->estado !== 'pendente') {
            throw new UnprocessableEntityHttpException('Só é possível cancelar encomendas pendentes.');
        }

        $transacao = Yii::$app->db->beginTransaction();
        try {
            foreach ($encomenda->encomendaLinhas as $linha) {
                $linha->peca->updateCounters(['stock' => $linha->quantidade]);
            }
            $encomenda->estado = 'cancelada';
            $encomenda->save(false);
            $transacao->commit();
        } catch (\Throwable $e) {
            $transacao->rollBack();
            throw $e;
        }

        return $encomenda->toArray([], ['linhas']);
    }

    private function encontrarDoCliente($id)
    {
        $encomenda = Encomenda::findOne($id);
        if ($encomenda === null) {
            throw new NotFoundHttpException('Encomenda não encontrada.');
        }
        if ($encomenda->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Esta encomenda não é tua.');
        }
        return $encomenda;
    }
}
