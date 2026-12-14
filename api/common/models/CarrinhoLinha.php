<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "carrinho_linha".
 *
 * @property int $id
 * @property int $user_id
 * @property int $peca_id
 * @property int $quantidade
 *
 * @property Peca $peca
 * @property User $user
 */
class CarrinhoLinha extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'carrinho_linha';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['quantidade'], 'default', 'value' => 1],
            [['user_id', 'peca_id'], 'required'],
            [['user_id', 'peca_id', 'quantidade'], 'integer'],
            [['quantidade'], 'integer', 'min' => 1],
            [['quantidade'], 'validarStock'],
            [['user_id', 'peca_id'], 'unique', 'targetAttribute' => ['user_id', 'peca_id']],
            [['peca_id'], 'exist', 'skipOnError' => true, 'targetClass' => Peca::class, 'targetAttribute' => ['peca_id' => 'id']],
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
            'peca_id' => 'Peça',
            'quantidade' => 'Quantidade',
        ];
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

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function validarStock($attribute)
    {
        if ($this->peca !== null && $this->quantidade > $this->peca->stock) {
            $this->addError($attribute, 'Só há ' . $this->peca->stock . ' unidades em stock.');
        }
    }

    public function getSubtotal()
    {
        return round($this->quantidade * $this->peca->preco, 2);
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
            'foto_url' => function () {
                return $this->peca->getFotoUrl();
            },
            'preco' => function () {
                return (float)$this->peca->preco;
            },
            'stock' => function () {
                return (int)$this->peca->stock;
            },
            'quantidade' => function () {
                return (int)$this->quantidade;
            },
            'subtotal' => function () {
                return $this->getSubtotal();
            },
        ];
    }
}
