
<?php

use yii\helpers\Html;

$this->title = 'VeloRent — аренда электровелосипедов';
?>

<div class="hero">
    <div class="container">
        <div class="hero-content">
            <span class="hero-label">ПУТЕШЕСТВУЙ. ОТКРЫВАЙ. НАСЛАЖДАЙСЯ.</span>

            <h1>
                Открой природу<br>
                на двух колёсах
            </h1>

            <p>
                Арендуйте электровелосипед и отправляйтесь
                навстречу новым впечатлениям по живописным
                эко-тропам.
            </p>

            <?= Html::a('Выбрать велосипед', ['/site/bikes'], [
            'class' => 'btn btn-success hero-button pulse-button'
            ]) ?>
        </div>
    </div>
</div>

<section class="advantages">
    <div class="container">
        <div class="section-heading">
            <span>ПОЧЕМУ VELОRENT?</span>
            <h2>Прогулки с удовольствием</h2>
            <p>Всё необходимое для комфортного путешествия.</p>
        </div>

        <div class="row">

            <div class="col-md-4">
                <div class="advantage-card">
                    <div class="advantage-icon">🚲</div>
                    <h3>Современные велосипеды</h3>
                    <p>
                        Удобные электровелосипеды с надёжным
                        аккумулятором для долгих прогулок.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="advantage-card">
                    <div class="advantage-icon">🌿</div>
                    <h3>Красивые маршруты</h3>
                    <p>
                        Откройте для себя лесные дороги,
                        парки и живописные природные места.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="advantage-card">
                    <div class="advantage-icon">☀️</div>
                    <h3>Лёгкая аренда</h3>
                    <p>
                        Выберите велосипед, забронируйте
                        прогулку и отправляйтесь в путь.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="routes">
    <div class="container">
        <div class="section-heading">
            <span>ИССЛЕДУЙТЕ ОКРУЖАЮЩИЙ МИР</span>
            <h2>Популярные маршруты</h2>
            <p>Выберите направление для следующего путешествия.</p>
        </div>

        <div class="row">

            <div class="col-md-4">
                <div class="route-card">
                    <div class="route-image route-image-one"></div>
                    <div class="route-info">
                        <h3>Лесная тропа</h3>
                        <p>Тихий маршрут среди деревьев и свежего воздуха.</p>
                        <span>Лёгкий уровень</span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="route-card">
                    <div class="route-image route-image-two"></div>
                    <div class="route-info">
                        <h3>Парковый маршрут</h3>
                        <p>Спокойная прогулка по зелёным парковым дорожкам.</p>
                        <span>Лёгкий уровень</span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="route-card">
                    <div class="route-image route-image-three"></div>
                    <div class="route-info">
                        <h3>Природные просторы</h3>
                        <p>Путешествие по открытым дорогам и красивым пейзажам.</p>
                        <span>Средний уровень</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="call-to-action">
    <div class="container">
        <h2>Пора отправляться в путь!</h2>
        <p>Выберите электровелосипед и откройте новые маршруты.</p>

        <?= Html::a('Связаться с нами', ['/site/contact'], [
            'class' => 'btn btn-light'
        ]) ?>
    </div>
</section>
