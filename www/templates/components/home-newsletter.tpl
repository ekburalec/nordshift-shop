<section class="home-page__newsletter dark-mode" id="newsletter" aria-labelledby="newsletter-title">
    <h2 class="home-page__newsletter-title storefront-page__section-title" id="newsletter-title">Подписка на рассылку</h2>
    <div class="home-page__newsletter-intro">
        <p>Оставьте свой адрес и первыми получайте от нас полезную информацию, новости и акции.</p>
    </div>
    <form class="home-page__subscribe" method="post" action="<?= HOST ?>newsletter/subscribe" data-newsletter>
        <?= csrfField() ?>
        <input type="hidden" name="personal_version" value="<?= e($newsletter['versions']['personal']) ?>">
        <input type="hidden" name="mailing_version" value="<?= e($newsletter['versions']['mailing']) ?>">
        <div class="home-page__newsletter-fields">
            <fieldset class="home-page__topics" aria-describedby="newsletter-topics-error">
                <legend class="sr-only">Темы рассылки</legend>
                <div hidden data-newsletter-all-control>
                    <label class="home-page__topic" for="newsletter-all">
                        <input id="newsletter-all" type="checkbox" data-newsletter-all> Все
                    </label>
                </div>
                <?php foreach ($newsletterTopics as $key => $topic): ?>
                    <label class="home-page__topic" for="newsletter-<?= e($key) ?>">
                        <input id="newsletter-<?= e($key) ?>" type="checkbox" name="topics[]" value="<?= e($key) ?>"
                            <?php if (in_array($key, $newsletterInput['topics'], true)): ?>checked<?php endif; ?>
                            data-newsletter-topic>
                        <?= e($topic['label']) ?>
                    </label>
                <?php endforeach; ?>
            </fieldset>
            <p id="newsletter-topics-error" role="alert"><?= e($newsletterErrors['topics'] ?? '') ?></p>
            <div class="home-page__email-row">
                <label class="sr-only" for="newsletter-email">Ваш email</label>
                <input class="input" id="newsletter-email" name="email" type="email" autocomplete="email"
                    value="<?= e($newsletterInput['email'] ?? '') ?>" placeholder="Ваш E-mail" maxlength="254" required
                    aria-describedby="newsletter-email-error"
                    <?php if (isset($newsletterErrors['email'])): ?>aria-invalid="true"<?php endif; ?>>
                <button class="btn btn--primary" type="submit">Подписаться</button>
            </div>
            <p id="newsletter-email-error" role="alert"><?= e($newsletterErrors['email'] ?? '') ?></p>
            <?php if ($newsletterSuccess !== null): ?>
                <p id="newsletter-feedback" role="status"><?= e($newsletterSuccess) ?></p>
            <?php endif; ?>
        </div>
        <fieldset class="home-page__consents">
            <legend class="sr-only">Согласия на подписку</legend>
            <div class="home-page__consent">
                <input id="newsletter-personal" name="personal" type="checkbox" value="1" required
                    aria-describedby="newsletter-personal-error"
                    <?php if (isset($newsletterErrors['personal'])): ?>aria-invalid="true"<?php endif; ?>
                    <?php if (!empty($newsletterInput['personal'])): ?>checked<?php endif; ?>>
                <div>
                    <label for="newsletter-personal">Я даю согласие на обработку моих персональных данных</label>
                    в соответствии с <a class="home-page__policy" href="<?= HOST ?>pages/<?= e($newsletter['policy']) ?>">политикой</a>
                    и <a class="home-page__policy" href="<?= HOST ?>pages/<?= e($newsletter['personal']) ?>">условиями согласия</a>.
                    <p id="newsletter-personal-error" role="alert"><?= e($newsletterErrors['personal'] ?? '') ?></p>
                </div>
            </div>
            <div class="home-page__consent">
                <input id="newsletter-mailing" name="mailing" type="checkbox" value="1" required
                    aria-describedby="newsletter-mailing-error"
                    <?php if (isset($newsletterErrors['mailing'])): ?>aria-invalid="true"<?php endif; ?>
                    <?php if (!empty($newsletterInput['mailing'])): ?>checked<?php endif; ?>>
                <div>
                    <label for="newsletter-mailing">Я даю согласие на получение информационной рассылки.</label>
                    <a class="home-page__policy" href="<?= HOST ?>pages/<?= e($newsletter['mailing']) ?>">Условия согласия</a>
                    <p id="newsletter-mailing-error" role="alert"><?= e($newsletterErrors['mailing'] ?? '') ?></p>
                </div>
            </div>
        </fieldset>
    </form>
</section>
