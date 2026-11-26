<?php

namespace backend\controllers;

use Yii;
use common\models\Peca;
use backend\models\PecaSearch;
use yii\db\IntegrityException;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PecaController implements the CRUD actions for Peca model.
 */
class PecaController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Peca models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PecaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Peca model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Peca model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Peca();

        if ($this->request->isPost) {
            if ($this->guardar($model)) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Peca model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $this->guardar($model)) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Peca model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        try {
            $this->findModel($id)->delete();
        } catch (IntegrityException $e) {
            Yii::$app->session->setFlash('error', 'Não é possível apagar esta peça porque já foi encomendada. Podes pôr o stock a 0.');
            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->redirect(['index']);
    }

    // grava a peça, a lista de carros compatíveis e a foto
    private function guardar(Peca $model)
    {
        if (!$model->load($this->request->post())) {
            return false;
        }
        if (empty($model->carrosIds)) {
            $model->carrosIds = []; // nenhuma caixa marcada
        }
        $model->ficheiroFoto = UploadedFile::getInstance($model, 'ficheiroFoto');
        if (!$model->save()) {
            return false;
        }
        $model->guardarCarros();
        $model->guardarFoto();
        return true;
    }

    /**
     * Finds the Peca model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Peca the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Peca::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('A página pedida não existe.');
    }
}
