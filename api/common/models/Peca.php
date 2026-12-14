<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "peca".
 *
 * @property int $id
 * @property int $categoria_id
 * @property string $nome
 * @property string $marca
 * @property string $referencia
 * @property string|null $descricao
 * @property float $preco
 * @property int $stock
 * @property string|null $foto
 *
 * @property Avaliacao[] $avaliacaos
 * @property CarrinhoLinha[] $carrinhoLinhas
 * @property Carro[] $carros
 * @property Categoria $categoria
 * @property EncomendaLinha[] $encomendaLinhas
 * @property PecaCarro[] $pecaCarros
 * @property User[] $users
 * @property User[] $users0
 */
class Peca extends \yii\db\ActiveRecord
{
    // ids dos carros escolhidos no formulário do backoffice
    public $carrosIds = [];

    // ficheiro da foto enviado no formulário do backoffice
    public $ficheiroFoto;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'peca';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['descricao', 'foto'], 'default', 'value' => null],
            [['stock'], 'default', 'value' => 0],
            [['categoria_id', 'nome', 'marca', 'referencia', 'preco'], 'required'],
            [['categoria_id', 'stock'], 'integer'],
            [['descricao'], 'string'],
            [['preco'], 'number', 'min' => 0],
            [['stock'], 'integer', 'min' => 0],
            [['carrosIds'], 'each', 'rule' => ['integer']],
            [['ficheiroFoto'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp'],
            [['nome'], 'string', 'max' => 120],
            [['marca'], 'string', 'max' => 60],
            [['referencia'], 'string', 'max' => 30],
            [['foto'], 'string', 'max' => 255],
            [['referencia'], 'unique'],
            [['categoria_id'], 'exist', 'skipOnError' => true, 'targetClass' => Categoria::class, 'targetAttribute' => ['categoria_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'categoria_id' => 'Categoria',
            'nome' => 'Nome',
            'marca' => 'Marca',
            'referencia' => 'Referência',
            'descricao' => 'Descrição',
            'preco' => 'Preço',
            'stock' => 'Stock',
            'foto' => 'Foto',
            'carrosIds' => 'Carros compatíveis',
            'ficheiroFoto' => 'Foto',
        ];
    }

    /**
     * Gets query for [[Avaliacaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAvaliacaos()
    {
        return $this->hasMany(Avaliacao::class, ['peca_id' => 'id']);
    }

    /**
     * Gets query for [[CarrinhoLinhas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCarrinhoLinhas()
    {
        return $this->hasMany(CarrinhoLinha::class, ['peca_id' => 'id']);
    }

    /**
     * Gets query for [[Carros]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCarros()
    {
        return $this->hasMany(Carro::class, ['id' => 'carro_id'])->viaTable('peca_carro', ['peca_id' => 'id']);
    }

    /**
     * Gets query for [[Categoria]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoria()
    {
        return $this->hasOne(Categoria::class, ['id' => 'categoria_id']);
    }

    /**
     * Gets query for [[EncomendaLinhas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEncomendaLinhas()
    {
        return $this->hasMany(EncomendaLinha::class, ['peca_id' => 'id']);
    }

    /**
     * Gets query for [[PecaCarros]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPecaCarros()
    {
        return $this->hasMany(PecaCarro::class, ['peca_id' => 'id']);
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(User::class, ['id' => 'user_id'])->viaTable('avaliacao', ['peca_id' => 'id']);
    }

    /**
     * Gets query for [[Users0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers0()
    {
        return $this->hasMany(User::class, ['id' => 'user_id'])->viaTable('carrinho_linha', ['peca_id' => 'id']);
    }

    public function afterFind()
    {
        parent::afterFind();
        $this->carrosIds = $this->getPecaCarros()->select('carro_id')->column();
    }

    // grava a lista de carros compatíveis escolhidos no backoffice
    public function guardarCarros()
    {
        PecaCarro::deleteAll(['peca_id' => $this->id]);
        foreach ((array)$this->carrosIds as $carroId) {
            $pecaCarro = new PecaCarro();
            $pecaCarro->peca_id = $this->id;
            $pecaCarro->carro_id = $carroId;
            $pecaCarro->save();
        }
    }

    // guarda a foto enviada na pasta backend/web/uploads/pecas
    public function guardarFoto()
    {
        if ($this->ficheiroFoto === null) {
            return;
        }
        $pasta = Yii::getAlias('@backend/web/uploads/pecas');
        if (!is_dir($pasta)) {
            mkdir($pasta, 0775, true);
        }
        $nome = $this->referencia . '-' . time() . '.' . $this->ficheiroFoto->extension;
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
        return Yii::$app->request->hostInfo . Yii::$app->request->baseUrl . '/uploads/pecas/' . $this->foto;
    }

    public function getMediaEstrelas()
    {
        $media = $this->getAvaliacaos()->average('estrelas');
        return $media === null ? null : round((float)$media, 1);
    }

    public function fields()
    {
        return [
            'id',
            'categoria_id' => function () {
                return (int)$this->categoria_id;
            },
            'categoria' => function () {
                return $this->categoria->nome;
            },
            'nome',
            'marca',
            'referencia',
            'descricao',
            'preco' => function () {
                return (float)$this->preco;
            },
            'stock' => function () {
                return (int)$this->stock;
            },
            'foto_url' => function () {
                return $this->getFotoUrl();
            },
            'media_estrelas' => function () {
                return $this->getMediaEstrelas();
            },
            'carros_ids' => function () {
                return array_map('intval', $this->carrosIds);
            },
        ];
    }

    public function extraFields()
    {
        return [
            'carros',
            'avaliacoes' => function () {
                return $this->getAvaliacaos()->orderBy(['data' => SORT_DESC])->all();
            },
        ];
    }
}
