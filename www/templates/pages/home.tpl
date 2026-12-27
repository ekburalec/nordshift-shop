<?php $pageTitle = 'Всё для зимнего маршрута — NORDSHIFT'; $pageDescription = 'Снегоходы, экипировка и запчасти в каталоге NORDSHIFT.'; ?>
<!DOCTYPE html>
<html lang="ru"><head><?php include ROOT . 'templates/partials/head.tpl'; ?></head>
<body>
<?php include ROOT . 'templates/partials/header.tpl'; ?>
<main class="storefront-page" id="main">
    <section class="storefront-hero storefront-hero--page dark-mode">
        <div class="storefront-hero__content">
            <h1 class="storefront-hero__heading">Зима начинается<br>с вашего маршрута</h1>
            <p class="storefront-hero__description">Снегоходы, экипировка и запчасти.<br>Соберите всё для следующего выезда.</p>
            <a class="btn btn--primary btn--large" href="<?= HOST ?>catalog?category=snowmobiles">Выбрать снегоход</a>
        </div>
        <div class="storefront-hero__gallery" role="group" aria-label="Зимние маршруты" data-route-gallery>
            <div class="storefront-hero__track" id="route-gallery-track" role="group" aria-label="Кадры зимних маршрутов" tabindex="0" data-route-track>
                <figure class="storefront-hero__slide"><img class="storefront-hero__image" src="<?= asset('assets/img/routes/forest.webp') ?>" alt="Райдер на снегоходе среди заснеженных елей" width="1200" height="800" fetchpriority="high"><figcaption>Лес и целина</figcaption></figure>
                <figure class="storefront-hero__slide"><img class="storefront-hero__image" src="<?= asset('assets/img/routes/touring.webp') ?>" alt="Снегоход с багажом на открытом снежном плато" width="1200" height="800" loading="lazy"><figcaption>Дальний маршрут</figcaption></figure>
                <figure class="storefront-hero__slide"><img class="storefront-hero__image" src="<?= asset('assets/img/routes/fishing.webp') ?>" alt="Снегоход у замёрзшего озера" width="1200" height="800" loading="lazy"><figcaption>Зимняя рыбалка</figcaption></figure>
            </div>
            <div class="storefront-hero__gallery-controls" data-route-controls hidden>
                <?php foreach (['Лес и целина', 'Дальний маршрут', 'Зимняя рыбалка'] as $route): ?><button class="storefront-hero__gallery-step" type="button" aria-label="<?= e($route) ?>" aria-controls="route-gallery-track" data-route-step></button><?php endforeach; ?>
            </div><p class="visually-hidden" role="status" data-route-status></p>
        </div>
    </section>
    <section class="storefront-page__section home-page__catalog" aria-label="Каталог товаров">
        <nav class="catalog-rail catalog-rail--categories" aria-label="Категории снегоходов" data-catalog-rail>
            <div class="catalog-rail__viewport" data-rail-viewport><ul class="catalog-rail__list">
                <?php foreach ($collections as $slug => $title): ?>
                    <li><a class="catalog-rail__link" href="<?= HOST ?>catalog?category=snowmobiles&amp;collection=<?= e($slug) ?>"><?= e($title) ?></a></li>
                <?php endforeach; ?>
            </ul></div>
            <div class="catalog-rail__track" data-rail-track aria-hidden="true" hidden><span class="catalog-rail__thumb"></span></div>
        </nav>
        <nav class="catalog-rail catalog-rail--brands" aria-label="Бренды снегоходов" data-catalog-rail>
            <div class="catalog-rail__viewport" data-rail-viewport><ul class="catalog-rail__list">
                <?php foreach ($railBrands as $slug => $title): ?>
                    <li><a class="catalog-rail__link" href="<?= HOST ?>catalog?category=snowmobiles&amp;brand=<?= e($slug) ?>"><span class="catalog-rail__wordmark"><?= e($title) ?></span></a></li>
                <?php endforeach; ?>
            </ul></div>
            <div class="catalog-rail__track" data-rail-track aria-hidden="true" hidden><span class="catalog-rail__thumb"></span></div>
        </nav>
        <div class="home-page__categories">
            <h2 class="storefront-page__section-title home-page__categories-title">Категории товаров</h2>
            <?php foreach ($categories as $category): ?>
                <a class="category-tile" href="<?= HOST ?>catalog?category=<?= e($category['slug']) ?>">
                    <img src="<?= e(asset('assets/img/' . $categoryImages[$category['slug']])) ?>"
                        alt="" width="480" height="360" loading="lazy" decoding="async">
                    <span><?= e($category['title']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="home-page__promotion" aria-labelledby="promotion-title">
        <div class="home-page__promotion-content">
            <h2 class="home-page__promotion-title" id="promotion-title">Подготовьте снегоход к сезону</h2>
            <p class="home-page__promotion-description">Запчасти, расходники и аксессуары для обслуживания зимней техники.</p>
            <a class="btn btn--primary" href="<?= HOST ?>catalog?category=spare_parts">Подобрать запчасти</a>
        </div>
        <img class="home-page__promotion-image" src="<?= e(asset('assets/img/season-maintenance.webp')) ?>"
            alt="Механик осматривает привод снегохода в мастерской" width="1200" height="800"
            loading="lazy" decoding="async">
    </section>
    <section class="storefront-page__section home-page__benefits" id="benefits" aria-labelledby="benefits-title">
        <h2 class="storefront-page__section-title" id="benefits-title">От выбора до выезда</h2>
        <dl>
            <div>
                <dt>
                    <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                        <use href="<?= asset('assets/img/icons/sprite.svg') ?>#filter"></use>
                    </svg>
                    Подбор под задачу
                </dt>
                <dd>В каталоге есть отдельные фильтры для снегоходов, экипировки и запчастей.</dd>
            </div>
            <div>
                <dt>
                    <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                        <use href="<?= asset('assets/img/icons/sprite.svg') ?>#truck"></use>
                    </svg>
                    Доставка в ваш регион
                </dt>
                <dd>Стоимость доставки транспортной компанией согласуем отдельно.</dd>
            </div>
            <div>
                <dt>
                    <svg class="icon" width="24" height="24" aria-hidden="true" focusable="false">
                        <use href="<?= asset('assets/img/icons/sprite.svg') ?>#tool"></use>
                    </svg>
                    Совместимость деталей
                </dt>
                <dd>Если в карточке запчасти есть список совместимости, сверьте марку, модель и год выпуска техники.</dd>
            </div>
        </dl>
    </section>
    <?php if ($riderReviews !== []): ?>
        <section class="storefront-page__section home-page__reviews" id="rider-reviews" aria-labelledby="rider-reviews-title">
            <h2 class="storefront-page__section-title" id="rider-reviews-title">Истории райдеров</h2>
            <ul class="home-page__review-list">
                <?php foreach ($riderReviews as $review): ?>
                    <li>
                        <figure class="home-page__review">
                            <?php if (!empty($review['image'])): ?>
                                <img class="home-page__review-image" src="<?= e(asset($review['image'])) ?>"
                                    alt="<?= e($review['imageAlt']) ?>" width="<?= (int) $review['imageWidth'] ?>"
                                    height="<?= (int) $review['imageHeight'] ?>" loading="lazy">
                            <?php endif; ?>
                            <blockquote>
                                <p><?= e($review['quote']) ?></p>
                            </blockquote>
                            <figcaption>
                                <?php if (!empty($review['editorial'])): ?>
                                    <strong>Редакционная история</strong>
                                <?php elseif (!empty($review['author'])): ?>
                                    <strong><?= e($review['author']) ?></strong>
                                <?php endif; ?>
                                <span><?= e($review['product']) ?></span>
                            </figcaption>
                        </figure>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
    <?php if ($videoReviews !== []): ?>
        <?php include ROOT . 'templates/components/home-video-reviews.tpl'; ?>
    <?php endif; ?>
    <?php if ($testDrive !== null): ?>
        <?php include ROOT . 'templates/components/home-test-drive.tpl'; ?>
    <?php endif; ?>
    <?php if ($newsletter !== null): ?>
        <?php include ROOT . 'templates/components/home-newsletter.tpl'; ?>
    <?php endif; ?>
</main>
<?php include ROOT . 'templates/partials/footer.tpl'; ?>
</body></html>
