<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "encomenda_linha".
 *
 * @property int $id
 * @property int $encomenda_id
 * @property int $peca_id
 * @property int $quantidade
 * @property float $preco_unitario
 *
 * @property Encomenda $encomenda
 * @property Peca $peca
 */
class EncomendaLinha extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'encomenda_linha';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['encomenda_id', 'peca_id', 'quantidade', 'preco_unitario'], 'required'],
            [['encomenda_id', 'peca_id', 'quantidade'], 'integer'],
            [['preco_unitario'], 'number'],
            [['encomenda_id'], 'exist', 'skipOnError' => true, 'targetClass' => Encomenda::class, 'targetAttribute' => ['encomenda_id' => 'id']],
            [['peca_id'], 'exist', 'skipOnError' => true, 'targetClass' => Peca::class, 'targetAttribute' => ['peca_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'encomenda_id' => 'Encomenda',
            'peca_id' => 'Peça',
            'quantidade' => 'Quantidade',
            'preco_unitario' => 'Preço unitário',
        ];
    }

    /**
     * Gets query for [[Encomenda]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEncomenda()
    {
        return $this->hasOne(Encomenda::class, ['id' => 'encomenda_id']);
    }

    /**
     * Gets query for [[Peca]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPeca()
    {
        return $this->hasOne(Peca::class, ['id' => 'peca_id']);
    }

    public function fields()
    {
        return [
            'id',
            'peca_id' => function () {
                return (int)$this->peca_id;
            },
            'nome' => function () {
                return $this->peca->nome;
            },
            'referencia' => function () {
                return $this->peca->referencia;
            },
            'quantidade' => function () {
                return (int)$this->quantidade;
            },
            'preco_unitario' => function () {
                return (float)$this->preco_unitario;
            },
            'subtotal' => function () {
                return round($this->quantidade * $this->preco_unitario, 2);
            },
        ];
    }
}
