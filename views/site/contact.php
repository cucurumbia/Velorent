
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Контакты';

?>

<div class="container py-5">

    <h1 class="text-center mb-3">Свяжитесь с нами</h1>

    <p class="text-center text-muted mb-5">
        Остались вопросы? Напишите нам, и мы поможем
        подобрать подходящий велосипед и маршрут.
    </p>

    <div class="row">

        <!-- Форма -->
        <div class="col-md-7 mb-4">

            <div class="contact-form-block">

                <h3>Форма обратной связи</h3>

                <p class="text-muted mb-4">
                    Заполните форму, и мы свяжемся с вами.
                </p>

                <?php $form = ActiveForm::begin(); ?>

                <?= $form->field($model, 'name')
                    ->textInput(['placeholder' => 'Введите ваше имя']) ?>

                <?= $form->field($model, 'email')
                    ->textInput(['placeholder' => 'Введите вашу электронную почту']) ?>

                <?= $form->field($model, 'subject')
                    ->textInput(['placeholder' => 'Тема сообщения']) ?>

                <?= $form->field($model, 'body')
                    ->textarea(['rows' => 5, 'placeholder' => 'Ваше сообщение']) ?>

                <?= Html::submitButton('Отправить сообщение', [
                    'class' => 'btn btn-success px-4'
                ]) ?>

                <?php ActiveForm::end(); ?>

            </div>

        </div>

        <!-- Контактная информация -->
        <div class="col-md-5 mb-4">

            <div class="contact-info">

                <h3>Наши контакты</h3>

                <div class="contact-item">
                    <span>Телефон</span>
                    <p>+7 (900) 000-00-00</p>
                </div>

                <div class="contact-item">
                    <span>Электронная почта</span>
                    <p>hello@velorent.ru</p>
                </div>

                <div class="contact-item">
                    <span>Адрес</span>
                    <p>Ваш город, адрес пункта проката</p>
                </div>

                <div class="contact-item">
                    <span>Время работы</span>
                    <p>Ежедневно: 09:00–20:00</p>
                </div>

            </div>

        </div>

    </div>

</div>
