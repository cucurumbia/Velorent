<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * ContactForm is the model behind the contact form.
 */
class ContactForm extends Model
{
    public $name;
    public $email;
    public $subject;
    public $body;
    public $verifyCode;


    /**
     * @return array the validation rules.
     */
    public function rules()
{
    return [
        [['name', 'email', 'subject', 'body'], 'required',
            'message' => 'Заполните это поле.'],

        ['email', 'email',
            'message' => 'Введите корректный адрес электронной почты.'],

        [['name', 'subject', 'body'], 'string'],
    ];
}

public function attributeLabels()
{
    return [
        'name' => 'Ваше имя',
        'email' => 'Электронная почта',
        'subject' => 'Тема сообщения',
        'body' => 'Текст сообщения',
    ];
}



    /**
     * Sends an email to the specified email address using the information collected by this model.
     * @param string $email the target email address
     * @return bool whether the model passes validation
     */
    public function contact($email)
    {
        if ($this->validate()) {
            Yii::$app->mailer->compose()
                ->setTo($email)
                ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
                ->setReplyTo([$this->email => $this->name])
                ->setSubject($this->subject)
                ->setTextBody($this->body)
                ->send();

            return true;
        }
        return false;
    }
}

