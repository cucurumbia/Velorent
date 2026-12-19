
<?php

$this->title = 'О нас';

?>

<div class="container py-5">

    <h1 class="text-center mb-4">О VeloRent</h1>

    <div class="row align-items-center mb-5">

        <div class="col-md-6">
            <h2>Путешествуйте свободно</h2>

            <p>
                VeloRent — сервис аренды электровелосипедов
                для тех, кто любит активный отдых и природу.
            </p>

            <p>
                Мы помогаем открывать новые места, исследовать
                живописные маршруты и наслаждаться поездками
                без лишних усилий.
            </p>
        </div>

        <div class="col-md-6">
            <img src="<?= Yii::getAlias('@web/images/hero.jpg') ?>"
                 class="img-fluid rounded"
                 alt="Электровелосипед на природе">
        </div>

    </div>

    <h2 class="text-center mb-4">Почему выбирают нас?</h2>

    <div class="row text-center">

        <div class="col-md-4 mb-3">
            <div class="advantage-card">
                <h3>Современные велосипеды</h3>
                <p>Удобные электровелосипеды для разных маршрутов.</p>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="advantage-card">
                <h3>Красивые маршруты</h3>
                <p>Лесные тропы, парки и живописные природные места.</p>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="advantage-card">
                <h3>Комфортный отдых</h3>
                <p>Исследуйте окружающий мир в собственном темпе.</p>
            </div>
        </div>

    </div>

</div>
