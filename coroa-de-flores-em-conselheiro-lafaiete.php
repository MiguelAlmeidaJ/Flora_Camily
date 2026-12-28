<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$pageTitle = 'Coroa de Flores em Conselheiro Lafaiete | Flora Camily';
$pageDescription = 'Compre coroa de flores em Conselheiro Lafaiete, MG, com a Flora Camily. Consulte modelos, personalize a faixa e combine a entrega pelo WhatsApp.';
$canonicalUrl = absoluteUrl('/coroa-de-flores-em-conselheiro-lafaiete');
$seoType = 'website';
$heroImage = siteHeroImage();
$heroFallback = siteLogo();
$seoImage = absoluteUrl($heroImage);
$pageWhatsAppUrl = storeWhatsAppUrl('Olá! Gostaria de comprar uma coroa de flores na Flora Camily para entrega em Conselheiro Lafaiete!');

$catalogUrl = 'loja';
$crownOptions = [];
foreach (categoryTree() as $root) {
    if ((string) ($root['slug'] ?? '') === 'coroas') {
        $catalogUrl = 'loja?categoria=coroas';
        $crownOptions = $root['children'] ?? [];
        break;
    }
}

$categoryDescriptions = [
    'coroa-de-flores-simples' => 'Uma homenagem delicada e respeitosa, com uma composição discreta.',
    'coroa-de-flores-mediana' => 'Uma composição equilibrada para expressar carinho e solidariedade.',
    'coroa-de-flores-luxo' => 'Uma homenagem de maior presença, com arranjos florais mais elaborados.',
];

$faq = [
    [
        'question' => 'Onde comprar coroa de flores em Conselheiro Lafaiete?',
        'answer' => 'Você pode consultar o catálogo da Flora Camily ou falar com nossa equipe pelo WhatsApp para escolher uma coroa de flores e combinar os detalhes da entrega em Conselheiro Lafaiete, MG.',
    ],
    [
        'question' => 'Vocês entregam coroas de flores em velórios e cemitérios de Lafaiete?',
        'answer' => 'Informe o endereço do velório ou cemitério, o bairro e o horário da cerimônia. Nossa equipe verifica a disponibilidade de entrega para o local e confirma os detalhes do pedido com você.',
    ],
    [
        'question' => 'Quanto custa uma coroa de flores em Conselheiro Lafaiete?',
        'answer' => 'O valor depende do modelo escolhido e das condições de entrega. Consulte os preços no catálogo e confirme o frete e a disponibilidade com nossa equipe pelo WhatsApp.',
    ],
    [
        'question' => 'É possível pedir uma coroa de flores para o mesmo dia?',
        'answer' => 'Para pedidos com urgência, envie o local e o horário desejado pelo WhatsApp. A equipe verifica a disponibilidade de preparação e entrega antes de confirmar o pedido.',
    ],
    [
        'question' => 'Posso personalizar a mensagem da faixa?',
        'answer' => 'Sim. Informe o texto da homenagem e o nome da pessoa, família ou empresa que deseja assiná-la. Nossa equipe confirma esses detalhes antes da preparação.',
    ],
];

$structuredData = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => $pageTitle,
        'url' => $canonicalUrl,
        'description' => $pageDescription,
        'inLanguage' => 'pt-BR',
        'isPartOf' => [
            '@type' => 'WebSite',
            'name' => SITE_NAME,
            'url' => absoluteUrl('/'),
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => 'Coroa de flores em Conselheiro Lafaiete',
        'serviceType' => 'Coroas de flores e homenagens florais',
        'url' => $canonicalUrl,
        'description' => $pageDescription,
        'image' => $seoImage,
        'areaServed' => [
            '@type' => 'City',
            'name' => 'Conselheiro Lafaiete',
            'containedInPlace' => [
                '@type' => 'State',
                'name' => 'Minas Gerais',
            ],
        ],
        'provider' => [
            '@type' => 'Organization',
            'name' => SITE_NAME,
            'url' => absoluteUrl('/'),
            'logo' => absoluteUrl(siteLogo()),
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Início',
                'item' => absoluteUrl('/'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Coroa de Flores em Conselheiro Lafaiete',
                'item' => $canonicalUrl,
            ],
        ],
    ],
];

require __DIR__ . '/includes/header.php';
?>

<style>
.lafaiete-hero {
    padding: clamp(2.75rem, 6.5vw, 6rem) 0;
    background: radial-gradient(ellipse at 88% 25%, rgba(216,161,141,.19), transparent 42%),
        linear-gradient(120deg, var(--flora-cream-2), var(--flora-cream));
}
.lafaiete-hero h1 {
    color: var(--flora-olive);
    font-size: clamp(3rem, 5.8vw, 5.4rem);
    line-height: .99;
    letter-spacing: -.035em;
    margin: 1rem 0 1.25rem;
    max-width: 680px;
}
.lafaiete-lead {
    font-size: clamp(1rem, 1.5vw, 1.13rem);
    line-height: 1.8;
    color: #5f5a51;
    max-width: 610px;
}
.lafaiete-actions {
    display: flex;
    flex-wrap: wrap;
    gap: .7rem;
    margin-top: 1.65rem;
}
.lafaiete-actions .btn {
    min-height: 54px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: .98rem;
    padding: .9rem 1.35rem;
}
.lafaiete-hero-photo {
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,.56);
    border: 1px solid var(--flora-border);
    border-radius: 28px;
    aspect-ratio: 5 / 4;
    padding: clamp(.65rem, 2vw, 1.5rem);
    overflow: hidden;
    box-shadow: 0 20px 56px rgba(78,66,54,.08);
}
.lafaiete-hero-photo img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.lafaiete-trust {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1rem;
    padding: 1.4rem 0;
}
.lafaiete-trust > div {
    display: flex;
    align-items: center;
    gap: .7rem;
    color: var(--flora-olive);
    font-weight: 700;
    font-size: .88rem;
}
.lafaiete-icon {
    flex: 0 0 42px;
    width: 42px;
    height: 42px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: var(--flora-cream);
    color: var(--flora-olive);
    font-size: 1.2rem;
}
.lafaiete-section { padding: clamp(3rem, 6vw, 5.5rem) 0; }
.lafaiete-section h2 {
    color: var(--flora-olive);
    font-size: clamp(2.15rem, 4vw, 3.55rem);
    line-height: 1.05;
    margin-bottom: .9rem;
}
.lafaiete-section p { color: #625d55; line-height: 1.75; }
.lafaiete-heading { max-width: 760px; margin-bottom: 2rem; }
.lafaiete-card {
    border: 1px solid var(--flora-border);
    border-radius: 20px;
    padding: 1.5rem;
    height: 100%;
    background: #fff;
}
.lafaiete-card h3 { color: var(--flora-olive); font-size: 1.65rem; margin: .9rem 0 .5rem; }
.lafaiete-card a { color: var(--flora-olive); font-weight: 700; text-underline-offset: 4px; }
.lafaiete-checklist {
    list-style: none;
    padding: 0;
    margin: 0;
    display: grid;
    gap: 1rem;
}
.lafaiete-checklist li { display: flex; align-items: flex-start; gap: .75rem; line-height: 1.55; }
.lafaiete-checklist i { color: var(--flora-olive); font-size: 1.1rem; }
.lafaiete-faq details { border-bottom: 1px solid var(--flora-border); padding: 1.15rem 0; }
.lafaiete-faq details:first-child { border-top: 1px solid var(--flora-border); }
.lafaiete-faq summary { cursor: pointer; font-weight: 700; color: var(--flora-olive); line-height: 1.5; }
.lafaiete-faq p { margin: .85rem 0 0; }
.lafaiete-cta {
    background: var(--flora-olive);
    border-radius: 24px;
    padding: clamp(1.75rem, 4vw, 3.25rem);
    color: #fff;
}
.lafaiete-cta h2 { color: #fff; }
.lafaiete-cta p { color: #f1ede4; max-width: 650px; }
.lafaiete-cta .btn { border-radius: 999px; font-weight: 700; color: var(--flora-olive); }
@media (max-width: 767.98px) {
    .lafaiete-trust { grid-template-columns: 1fr; gap: .8rem; }
    .lafaiete-hero-photo { max-width: 520px; margin-inline: auto; }
}
@media (max-width: 575.98px) {
    .lafaiete-actions .btn { width: 100%; }
}
</style>

<section class="lafaiete-hero">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6">
                <p class="eyebrow mb-0"><i class="bi bi-geo-alt" aria-hidden="true"></i> Conselheiro Lafaiete, MG</p>
                <h1>Coroa de Flores em Conselheiro Lafaiete</h1>
                <p class="lafaiete-lead">
                    Preste sua homenagem com carinho e respeito. A Flora Camily ajuda você a escolher
                    a coroa de flores, personalizar a mensagem da faixa e organizar a entrega
                    em Conselheiro Lafaiete.
                </p>
                <div class="lafaiete-actions">
                    <a href="<?= e($pageWhatsAppUrl) ?>" target="_blank" rel="noopener" class="btn btn-brand">
                        <i class="bi bi-whatsapp me-2" aria-hidden="true"></i> Pedir pelo WhatsApp
                    </a>
                    <a href="<?= e($catalogUrl) ?>" class="btn btn-outline-brand">
                        Ver coroas de flores <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="lafaiete-hero-photo">
                    <img src="<?= e($heroImage) ?>"
                        alt="<?= e($heroImage === $heroFallback ? SITE_NAME : 'Composição de coroas de flores da Flora Camily') ?>"
                        data-fallback="<?= e($heroFallback) ?>"
                        onerror="this.onerror=null;this.src=this.dataset.fallback;this.alt='Flora Camily';"
                        fetchpriority="high">
                </div>
            </div>
        </div>
    </div>
</section>

<div class="border-bottom">
    <div class="container lafaiete-trust">
        <div><span class="lafaiete-icon"><i class="bi bi-chat-heart" aria-hidden="true"></i></span> Atendimento humano</div>
        <div><span class="lafaiete-icon"><i class="bi bi-card-text" aria-hidden="true"></i></span> Faixa personalizada</div>
        <div><span class="lafaiete-icon"><i class="bi bi-truck" aria-hidden="true"></i></span> Entrega acompanhada</div>
    </div>
</div>

<section class="lafaiete-section" aria-labelledby="modelos">
    <div class="container">
        <div class="lafaiete-heading">
            <h2 id="modelos">Escolha a coroa de flores para sua homenagem</h2>
            <p>Seja para uma despedida em família, uma homenagem de amigos ou uma manifestação
                de condolências de uma empresa, encontre uma composição adequada ao momento.</p>
        </div>
        <?php if ($crownOptions): ?>
            <div class="row g-3 g-lg-4">
                <?php foreach ($crownOptions as $option): ?>
                    <?php $slug = (string) ($option['slug'] ?? ''); ?>
                    <div class="col-sm-6 col-lg-4">
                        <article class="lafaiete-card d-flex flex-column">
                            <span class="lafaiete-icon"><i class="bi bi-flower1" aria-hidden="true"></i></span>
                            <h3><?= e((string) $option['name']) ?></h3>
                            <p><?= e($categoryDescriptions[$slug] ?? 'Consulte os modelos e valores disponíveis nesta seleção de homenagens.') ?></p>
                            <a class="mt-auto" href="loja?categoria=<?= e(rawurlencode($slug)) ?>">Consultar modelos <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <a href="<?= e($catalogUrl) ?>" class="btn btn-outline-brand mt-4">Acessar catálogo completo</a>
    </div>
</section>

<section class="lafaiete-section soft-section" aria-labelledby="entrega">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6">
                <h2 id="entrega">Entrega de coroas de flores em Lafaiete</h2>
                <p>Se você precisa enviar uma homenagem para um velório, cerimônia ou cemitério
                    em Conselheiro Lafaiete, fale com nossa equipe. Mesmo estando em outra cidade,
                    você pode solicitar a coroa de flores pelo WhatsApp e acompanhar a confirmação do pedido.</p>
                <p class="mb-0">A disponibilidade, o frete e o prazo de entrega são confirmados pela equipe
                    de acordo com o endereço e horário da homenagem.</p>
            </div>
            <div class="col-lg-6">
                <div class="lafaiete-card">
                    <h3 class="mt-0">O que informar para organizar a entrega</h3>
                    <ul class="lafaiete-checklist mt-4">
                        <li><i class="bi bi-check-circle" aria-hidden="true"></i> Nome da pessoa homenageada e mensagem da faixa.</li>
                        <li><i class="bi bi-check-circle" aria-hidden="true"></i> Nome e endereço do local, incluindo o bairro.</li>
                        <li><i class="bi bi-check-circle" aria-hidden="true"></i> Data e horário da cerimônia ou da entrega desejada.</li>
                        <li><i class="bi bi-check-circle" aria-hidden="true"></i> Nome e telefone de quem está organizando o pedido.</li>
                    </ul>
                    <a href="<?= e($pageWhatsAppUrl) ?>" target="_blank" rel="noopener" class="btn btn-brand mt-4 text-white text-decoration-none">
                        <i class="bi bi-whatsapp me-2" aria-hidden="true"></i> Consultar entrega
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="lafaiete-section" aria-labelledby="como-pedir">
    <div class="container">
        <div class="lafaiete-heading">
            <h2 id="como-pedir">Como pedir sua coroa de flores</h2>
            <p>Organize a homenagem em três etapas, com o apoio de nossa equipe.</p>
        </div>
        <div class="row g-3 g-lg-4">
            <div class="col-md-4">
                <article class="lafaiete-card">
                    <span class="lafaiete-icon"><i class="bi bi-flower1" aria-hidden="true"></i></span>
                    <h3>Escolha a composição</h3>
                    <p class="mb-0">Veja o catálogo ou fale com a equipe sobre os modelos e os valores disponíveis.</p>
                </article>
            </div>
            <div class="col-md-4">
                <article class="lafaiete-card">
                    <span class="lafaiete-icon"><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
                    <h3>Personalize a faixa</h3>
                    <p class="mb-0">Envie a mensagem e os dados do local para que possamos organizar os detalhes.</p>
                </article>
            </div>
            <div class="col-md-4">
                <article class="lafaiete-card">
                    <span class="lafaiete-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
                    <h3>Confirme o pedido</h3>
                    <p class="mb-0">A equipe verifica a disponibilidade, confirma o frete e acompanha a preparação e a entrega.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="lafaiete-section soft-section" aria-labelledby="duvidas">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4">
                <h2 id="duvidas">Perguntas frequentes</h2>
                <p>Saiba mais sobre pedidos de coroas de flores em Conselheiro Lafaiete.</p>
                <a href="disk-coroas" class="fw-bold">Conheça também nosso Disk Coroas</a>
            </div>
            <div class="col-lg-8 lafaiete-faq">
                <?php foreach ($faq as $item): ?>
                    <details>
                        <summary><?= e($item['question']) ?></summary>
                        <p><?= e($item['answer']) ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="lafaiete-section">
    <div class="container">
        <div class="lafaiete-cta">
            <h2>Precisa de uma coroa de flores em Lafaiete?</h2>
            <p>Estamos aqui para ajudar você a organizar uma homenagem com respeito, cuidado
                e atenção aos detalhes.</p>
            <div class="lafaiete-actions">
                <a href="<?= e($pageWhatsAppUrl) ?>" target="_blank" rel="noopener" class="btn btn-light">
                    <i class="bi bi-whatsapp me-2" aria-hidden="true"></i> Falar com a Flora Camily
                </a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
