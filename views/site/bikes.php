
<?php

$this->title = 'Наши велосипеды';

?>

<div class="container py-5">

    <h1 class="text-center mb-3">Наши электровелосипеды</h1>

    <p class="text-center text-muted mb-5">
        Выберите велосипед для своего следующего путешествия.
    </p>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="route-card">

                <img src="<?= Yii::getAlias('@web/images/bike1.jpg') ?>"
                     class="img-fluid w-100"
                     alt="Горный электровелосипед">

                <div class="p-3">
                    <h3>Mountain Pro</h3>
                    <p>Мощный велосипед для лесных и горных маршрутов.</p>
                    <p><b>Запас хода:</b> до 80 км</p>
                    <p><b>Скорость:</b> до 25 км/ч</p>
                    <p><b>Тип:</b> Горный</p>
                    <a href="<?= Yii::$app->urlManager->createUrl(['site/contact']) ?>"
                       class="btn btn-success">Выбрать</a>
                </div>

            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="route-card">

                <img src="<?= Yii::getAlias('@web/images/bike2.jpg') ?>"
                     class="img-fluid w-100"
                     alt="Городской электровелосипед">

                <div class="p-3">
                    <h3>City Comfort</h3>
                    <p>Удобная модель для спокойных прогулок и парков.</p>
                    <p><b>Запас хода:</b> до 60 км</p>
                    <p><b>Скорость:</b> до 25 км/ч</p>
                    <p><b>Тип:</b> Городской</p>
                    <a href="<?= Yii::$app->urlManager->createUrl(['site/contact']) ?>"
                       class="btn btn-success">Выбрать</a>
                </div>

            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="route-card">

                <img src="<?= Yii::getAlias('@web/images/bike3.jpg') ?>"
                     class="img-fluid w-100"
                     alt="Туристический электровелосипед">

                <div class="p-3">
                    <h3>Tour Explorer</h3>
                    <p>Отличный вариант для длительных поездок на природе.</p>
                    <p><b>Запас хода:</b> до 100 км</p>
                    <p><b>Скорость:</b> до 25 км/ч</p>
                    <p><b>Тип:</b> Туристический</p>
                    <a href="<?= Yii::$app->urlManager->createUrl(['site/contact']) ?>"
                       class="btn btn-success">Выбрать</a>
                </div>

            </div>
        </div>

    </div>

</div>
