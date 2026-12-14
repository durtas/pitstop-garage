<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "carro".
 *
 * @property int $id
 * @property string $marca
 * @property string $modelo
 * @property int $ano_inicio
 * @property int $ano_fim
 *
 * @property PecaCarro[] $pecaCarros
 * @property Peca[] $pecas
 */
class Carro extends \yii\db\ActiveRecord
{
    // ficheiro da foto enviado no formulário do backoffice
    public $ficheiroFoto;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'carro';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['marca', 'modelo', 'ano_inicio', 'ano_fim'], 'required'],
            [['ano_inicio', 'ano_fim'], 'integer'],
            [['marca'], 'string', 'max' => 40],
            [['foto'], 'string', 'max' => 255],
            [['ficheiroFoto'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp'],
            [['ano_inicio', 'ano_fim'], 'integer', 'min' => 1950, 'max' => 2100],
            [['ano_fim'], 'compare', 'compareAttribute' => 'ano_inicio', 'operator' => '>=', 'type' => 'number'],
            [['modelo'], 'string', 'max' => 60],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'marca' => 'Marca',
            'modelo' => 'Modelo',
            'ano_inicio' => 'Ano de início',
            'ano_fim' => 'Ano de fim',
            'foto' => 'Foto',
            'ficheiroFoto' => 'Foto',
        ];
    }

    /**
     * Gets query for [[PecaCarros]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPecaCarros()
    {
        return $this->hasMany(PecaCarro::class, ['carro_id' => 'id']);
    }

    /**
     * Gets query for [[Pecas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPecas()
    {
        return $this->hasMany(Peca::class, ['id' => 'peca_id'])->viaTable('peca_carro', ['carro_id' => 'id']);
    }

    // por exemplo: Renault Clio IV (2012–2019)
    public function getDescricao()
    {
        return $this->marca . ' ' . $this->modelo . ' (' . $this->ano_inicio . '–' . $this->ano_fim . ')';
    }

    public function fields()
    {
        return [
            'id',
            'marca',
            'modelo',
            'ano_inicio' => function () {
                return (int)$this->ano_inicio;
            },
            'ano_fim' => function () {
                return (int)$this->ano_fim;
            },
            'descricao',
            'foto_url' => function () {
                return $this->getFotoUrl();
            },
        ];
    }

    // guarda a foto enviada na pasta backend/web/uploads/carros
    public function guardarFoto()
    {
        if ($this->ficheiroFoto === null) {
            return;
        }
        $pasta = Yii::getAlias('@backend/web/uploads/carros');
        if (!is_dir($pasta)) {
            mkdir($pasta, 0775, true);
        }
        $nome = 'carro-' . $this->id . '-' . time() . '.' . $this->ficheiroFoto->extension;
        if ($this->ficheiroFoto->saveAs($pasta . '/' . $nome)) {
            $this->foto = $nome;
            $this->updateAttributes(['foto']);
        }
    }

    public function getFotoUrl()
    {
        if ($this->foto === null) {
            return null;
        }
        return Yii::$app->request->hostInfo . Yii::$app->request->baseUrl . '/uploads/carros/' . $this->foto;
    }
}
