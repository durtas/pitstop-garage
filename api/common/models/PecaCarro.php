<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "peca_carro".
 *
 * @property int $peca_id
 * @property int $carro_id
 *
 * @property Carro $carro
 * @property Peca $peca
 */
class PecaCarro extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'peca_carro';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['peca_id', 'carro_id'], 'required'],
            [['peca_id', 'carro_id'], 'integer'],
            [['peca_id', 'carro_id'], 'unique', 'targetAttribute' => ['peca_id', 'carro_id']],
            [['carro_id'], 'exist', 'skipOnError' => true, 'targetClass' => Carro::class, 'targetAttribute' => ['carro_id' => 'id']],
            [['peca_id'], 'exist', 'skipOnError' => true, 'targetClass' => Peca::class, 'targetAttribute' => ['peca_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'peca_id' => 'Peca ID',
            'carro_id' => 'Carro ID',
        ];
    }

    /**
     * Gets query for [[Carro]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCarro()
    {
        return $this->hasOne(Carro::class, ['id' => 'carro_id']);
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

}
