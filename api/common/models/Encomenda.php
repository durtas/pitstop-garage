<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "encomenda".
 *
 * @property int $id
 * @property int $user_id
 * @property string $data
 * @property string $morada
 * @property string $codigo_postal
 * @property string $localidade
 * @property string $pagamento
 * @property string $estado
 * @property float $portes
 * @property float $total
 *
 * @property EncomendaLinha[] $encomendaLinhas
 * @property User $user
 */
class Encomenda extends \yii\db\ActiveRecord
{
    const ESTADOS = [
        'pendente' => 'Pendente',
        'paga' => 'Paga',
        'enviada' => 'Enviada',
        'entregue' => 'Entregue',
        'cancelada' => 'Cancelada',
    ];

    const PAGAMENTOS = [
        'mbway' => 'MB WAY',
        'multibanco' => 'Multibanco',
        'cobranca' => 'À cobrança',
    ];

    const PORTES = 4.90;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'encomenda';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['estado'], 'default', 'value' => 'pendente'],
            [['total'], 'default', 'value' => 0.00],
            [['user_id', 'data', 'morada', 'codigo_postal', 'localidade', 'pagamento'], 'required'],
            [['user_id'], 'integer'],
            [['data'], 'safe'],
            [['portes', 'total'], 'number'],
            [['morada'], 'string', 'max' => 150],
            [['codigo_postal'], 'string', 'max' => 8],
            [['localidade'], 'string', 'max' => 60],
            [['pagamento', 'estado'], 'string', 'max' => 20],
            [['estado'], 'in', 'range' => array_keys(self::ESTADOS)],
            [['pagamento'], 'in', 'range' => array_keys(self::PAGAMENTOS)],
            [['codigo_postal'], 'match', 'pattern' => '/^\\d{4}-\\d{3}$/', 'message' => 'O código postal tem de ser do tipo 2400-000.'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Cliente',
            'data' => 'Data',
            'morada' => 'Morada',
            'codigo_postal' => 'Código postal',
            'localidade' => 'Localidade',
            'pagamento' => 'Pagamento',
            'estado' => 'Estado',
            'portes' => 'Portes',
            'total' => 'Total',
        ];
    }

    /**
     * Gets query for [[EncomendaLinhas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEncomendaLinhas()
    {
        return $this->hasMany(EncomendaLinha::class, ['encomenda_id' => 'id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getEstadoTexto()
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    public function getPagamentoTexto()
    {
        return self::PAGAMENTOS[$this->pagamento] ?? $this->pagamento;
    }

    public function fields()
    {
        return [
            'id',
            'data',
            'estado',
            'estado_texto' => function () {
                return $this->getEstadoTexto();
            },
            'morada',
            'codigo_postal',
            'localidade',
            'pagamento',
            'pagamento_texto' => function () {
                return $this->getPagamentoTexto();
            },
            'portes' => function () {
                return (float)$this->portes;
            },
            'total' => function () {
                return (float)$this->total;
            },
            'num_artigos' => function () {
                return (int)$this->getEncomendaLinhas()->sum('quantidade');
            },
        ];
    }

    public function extraFields()
    {
        return [
            'linhas' => function () {
                return $this->encomendaLinhas;
            },
        ];
    }
}
