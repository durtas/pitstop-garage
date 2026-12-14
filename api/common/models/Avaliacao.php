<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "avaliacao".
 *
 * @property int $id
 * @property int $peca_id
 * @property int $user_id
 * @property int $estrelas
 * @property string|null $comentario
 * @property string $data
 *
 * @property Peca $peca
 * @property User $user
 */
class Avaliacao extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'avaliacao';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['comentario'], 'default', 'value' => null],
            [['peca_id', 'user_id', 'estrelas', 'data'], 'required'],
            [['peca_id', 'user_id', 'estrelas'], 'integer'],
            [['estrelas'], 'integer', 'min' => 1, 'max' => 5],
            [['comentario'], 'string'],
            [['data'], 'safe'],
            [['peca_id', 'user_id'], 'unique', 'targetAttribute' => ['peca_id', 'user_id'], 'message' => 'Já avaliaste esta peça.'],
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
            'peca_id' => 'Peça',
            'user_id' => 'Cliente',
            'estrelas' => 'Estrelas',
            'comentario' => 'Comentário',
            'data' => 'Data',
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

    public function fields()
    {
        return [
            'id',
            'peca_id' => function () {
                return (int)$this->peca_id;
            },
            'user_id' => function () {
                return (int)$this->user_id;
            },
            'autor' => function () {
                return $this->user->nome;
            },
            'estrelas' => function () {
                return (int)$this->estrelas;
            },
            'comentario',
            'data',
        ];
    }
}
