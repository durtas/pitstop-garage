<?php

namespace backend\modules\api\models;

use common\models\User;
use yii\base\Model;

class RegistoForm extends Model
{
    public $nome;
    public $email;
    public $password;
    public $telefone;
    public $nif;

    public function rules()
    {
        return [
            [['nome', 'email', 'password'], 'required'],
            [['nome', 'email', 'telefone', 'nif'], 'trim'],
            ['nome', 'string', 'max' => 100],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Este email já está registado.'],
            ['password', 'string', 'min' => 8],
            ['telefone', 'match', 'pattern' => '/^\d{9}$/', 'message' => 'O telefone tem de ter 9 dígitos.'],
            ['nif', 'match', 'pattern' => '/^\d{9}$/', 'message' => 'O NIF tem de ter 9 dígitos.'],
        ];
    }

    public function registar()
    {
        if (!$this->validate()) {
            return null;
        }
        $user = new User();
        $user->username = $this->email;
        $user->email = $this->email;
        $user->nome = $this->nome;
        $user->telefone = $this->telefone ?: null;
        $user->nif = $this->nif ?: null;
        $user->status = User::STATUS_ACTIVE;
        $user->setPassword($this->password);
        $user->generateAuthKey();
        $user->generateAccessToken();
        return $user->save(false) ? $user : null;
    }
}
