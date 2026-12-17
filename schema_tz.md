# Техническое задание: исправление микроразметки Schema.org

Сайт: **dentamed-sochi.ru**   ·   Дата: 20.10.2026   ·

Данные в документе сняты из живой вёрстки сайта (DOM и исходный HTML) 20.10.2026, не из кеша и не из документации. Все приведённые фрагменты JSON — реальный вывод сайта.

---

## 1. Что сейчас выводит сайт

CMS: WordPress, тема dentamed, плагины: Yoast SEO, EWWW Image Optimizer, Contact Form 7.

На каждой странице два блока:

| Блок | Как опознать в исходном коде | Кто генерирует |
| --- | --- | --- |
| Блок 1 | `<script type="application/ld+json" class="yoast-schema-graph">` | Плагин Yoast SEO, автоматически |
| Блок 2 | `<script type="application/ld+json"> без атрибута class,`<br>`выводится в wp_head сразу после тега shortlink` | Ручной код темы dentamed |

Что именно отдаёт каждый блок на разных типах страниц (проверено пофактно):

| Страница | Блок 1 — Yoast | Блок 2 — тема |
| --- | --- | --- |
| Главная | WebPage, BreadcrumbList, WebSite | `LocalBusiness + Dentist`<br>`@id .../#organization` |
| Статья<br>/bolit-zub-pod-mostom/ | Article, WebPage, ImageObject,<br>BreadcrumbList, WebSite, Person (admin_site) | Article, Person (врач), FAQPage |
| Услуга<br>/protezirovanie-zubov/<br>mostovidnye-zubnye-protezy/ | WebPage, ImageObject,<br>BreadcrumbList, WebSite | MedicalWebPage, Service,<br>Physician x2, FAQPage |
| Карточка врача<br>/doctor/jemeksuzjan-.../ | WebPage, ImageObject,<br>BreadcrumbList, WebSite | ProfilePage > Physician |
| /author/admin_site/ | ProfilePage, ImageObject,<br>BreadcrumbList, WebSite, Person | LocalBusiness + Dentist |

Ключевое наблюдение: полная карточка организации (адрес, телефон, часы работы, соцсети) существует только на главной странице. На всех остальных страницах клиника описывается заново и каждый раз по-другому.

## 2. Детальный разбор проблем

Для каждой проблемы: что видно в коде → почему это ошибка → где искать причину.

### 2.1. Два узла Article с одинаковым @id

**Критичность:** высокая (блокирующая)

На странице статьи оба блока объявляют Article с одним и тем же идентификатором:

```
// Блок 1 (Yoast)
{ "@type": "Article",
  "@id": "https://dentamed-sochi.ru/bolit-zub-pod-mostom/#article",
  "author": { "name": "admin_site", "@id": ".../#/schema/person/571b9e..." },
  "datePublished": "2026-04-14T11:10:16+00:00" }
 
// Блок 2 (тема)
{ "@type": "Article",
  "@id": "https://dentamed-sochi.ru/bolit-zub-pod-mostom/#article",
  "author": { "name": "Болит зуб под мостом", "@id": ".../bolit-zub-pod-mostom/#person" },
  "datePublished": "2026-04-14T14:10:16+03:00" }
```

Почему это ошибка. В JSON-LD @id — это уникальный идентификатор сущности. Два узла с одинаковым @id не считаются двумя статьями: парсер объединяет их в один объект. На выходе получается статья с двумя конфликтующими авторами и двумя вариантами даты публикации. Поисковая система не выбирает «лучший» вариант — она получает противоречивые данные и может обесценить весь граф страницы, а не только поле автора.

**Где смотреть:** шаблон вывода схемы в теме (поиск по строке application/ld+json в functions.php и папке inc/ или template-parts/).

**Охват:** все статьи сайта. Проверено на /bolit-zub-pod-mostom/, /bolit-zub-pod-vremennoj-koronkoj/, /kak-uhazhivat-za-zubnym-mostom/ — поведение одинаковое.

### 2.2. В поле «автор статьи» подставлен заголовок статьи

**Критичность:** высокая

Фрагмент блока 2 на трёх разных статьях:

```
/bolit-zub-pod-mostom/
  "author": { "@type": "Person",
              "@id":  ".../bolit-zub-pod-mostom/#person",
              "name": "Болит зуб под мостом",
              "url":  "https://dentamed-sochi.ru/bolit-zub-pod-mostom/" }
 
/bolit-zub-pod-vremennoj-koronkoj/
  "author": { "name": "Болит зуб под временной коронкой", ... }
 
/kak-uhazhivat-za-zubnym-mostom/
  "author": { "name": "Как ухаживать за зубным мостом", ... }
```

Почему это ошибка. В шаблон вместо данных автора подставлены get_the_title() и get_permalink(). Поля name, url и @id автора строятся от самой статьи. В результате на каждой статье создаётся отдельная «личность», названная заголовком этой статьи. Для медицинского контента это худший из возможных сигналов: формально у статьи автор есть, фактически авторство не подтверждено.

**Где смотреть:** блок формирования author в коде темы. Ошибка механическая — скопирован блок с заголовком и ссылкой.

### 2.3. Ссылка на врача ведёт в никуда: @id не совпадают

**Критичность:** высокая

В том же блоке 2 отдельным узлом присутствует настоящий автор:

```
{ "@type": "Person",
  "@id": "https://dentamed-sochi.ru/doctor/jemeksuzjan-ashot-sergeevich/#person",
  "name": "Эмексузян Ашот Сергеевич",
  "jobTitle": "Главный врач клиники, стоматолог-ортопед, хирург" }
```

Но на самой карточке врача узел объявлен с другим идентификатором:

```
// /doctor/jemeksuzjan-ashot-sergeevich/, блок темы
{ "@type": "ProfilePage",
  "@id": ".../doctor/jemeksuzjan-ashot-sergeevich/#profilepage",
  "mainEntity": {
      "@type": "Physician",
      "@id": ".../doctor/jemeksuzjan-ashot-sergeevich/#physician",   // ← #physician
      "name": "Эмексузян Ашот Сергеевич" } }
```

Почему это ошибка. Статьи ссылаются на #person, карточка врача объявлена как #physician. Это два разных идентификатора, то есть две разные сущности. Связь «врач со страницы врача = автор статьи» не образуется. Страницы услуг при этом используют корректный #physician — то есть внутри одного сайта два разных соглашения об идентификаторах.

**Дополнительно:** тип Physician в схеме наследуется от MedicalOrganization, то есть это медицинская организация (кабинет, практика), а не человек. Для авторства статьи нужен тип Person. Сейчас врач описан типом, который не может быть автором.

### 2.4. Автором всех статей в Yoast значится технический пользователь

**Критичность:** средняя

```
// Блок 1 (Yoast), повторяется на всех статьях
"author": { "name": "admin_site",
            "@id": "https://dentamed-sochi.ru/#/schema/person/571b9e2631f89a..." }
 
{ "@type": "Person",
  "@id":   "https://dentamed-sochi.ru/#/schema/person/571b9e2631f89a...",
  "name":  "admin_site",
  "url":   "https://dentamed-sochi.ru/author/admin_site/",
  "image": { "url": "https://secure.gravatar.com/avatar/...?d=mm" },
  "sameAs": [ "https://dentamed-sochi.ru" ] }
```

Почему это ошибка. Публичным автором медицинских материалов выступает служебная учётная запись с аватаром-заглушкой Gravatar. Дополнительно: страница /author/admin_site/ отдаёт код 200 и открыта к индексации (meta robots: index, follow) — это пустая мусорная страница в индексе.

### 2.5. Три разных описания клиники в трёх местах

**Критичность:** высокая

Организация описывается на сайте тремя несовместимыми способами:

| Где | Тип | @id | Состав |
| --- | --- | --- | --- |
| Главная<br>(блок темы) | LocalBusiness + Dentist | `.../#organization` | полный: адрес, телефон,<br>priceRange, часы, sameAs |
| Статья<br>(блок темы, publisher) | Organization | нет | name, url, logo |
| Услуга<br>(блок темы, provider) | MedicalOrganization | нет | name, адрес строкой,<br>telephone, url |

Фрагменты:

```
// Главная
{ "@type": ["LocalBusiness","Dentist"], "@id": "https://dentamed-sochi.ru/#organization",
  "name": "Стоматологическая клиника Дент-А-Мед в Сочи",
  "telephone": "+7 (988) 410-07-07",
  "address": { "@type": "PostalAddress", "streetAddress": "г.Сочи, ул.Советская д. 65, 2 этаж", ... } }
 
// Статья — publisher
"publisher": { "@type": "Organization", "name": "Дент-А-Мед",
               "url": "https://dentamed-sochi.ru", "logo": { ... } }   // без @id
 
// Услуга — provider
"provider": { "@type": "MedicalOrganization", "name": "Дент-А-Мед",
              "address": "г. Сочи, ул. Советская, д. 65, 2 этаж",      // строкой, не PostalAddress
              "telephone": "+7 (988) 410-07-07" }                      // без @id
```

Почему это ошибка. Без @id каждое такое описание — новая, отдельная организация. Получается, что издатель статей, исполнитель услуг и клиника на главной — три разных юрлица с похожими названиями. Накопление сигналов (отзывы, адрес, услуги, авторство) не происходит: они распределяются между тремя сущностями. Кроме того, название организации записано в двух вариантах — «Дент-А-Мед» и «Стоматологическая клиника Дент-А-Мед в Сочи».

### 2.6. На страницах услуг одна страница описана двумя сущностями

**Критичность:** высокая

```
// Блок 1 (Yoast)
{ "@type": "WebPage",
  "@id": "https://dentamed-sochi.ru/protezirovanie-zubov/mostovidnye-zubnye-protezy/" }
 
// Блок 2 (тема)
{ "@type": "MedicalWebPage",
  "@id": "https://dentamed-sochi.ru/protezirovanie-zubov/mostovidnye-zubnye-protezy/#webpage" }
```

Почему это ошибка. Один URL описан двумя узлами с разными идентификаторами. Хлебные крошки, главное изображение и язык привязаны к первому узлу, название и описание услуги — ко второму. Ни один из них не является полным. Правильно: один узел страницы с @id, равным каноническому URL, которому дополнительно присвоен тип MedicalWebPage.

### 2.7. Врачи на страницах услуг ни с чем не связаны

**Критичность:** средняя

Страница услуги отдаёт два узла Physician (Эмексузян, Медалиев), но ни Service, ни MedicalWebPage на них не ссылаются. Узлы висят в графе изолированно и не сообщают поисковику ничего: непонятно, оказывают ли эти врачи данную услугу, проверяли ли они текст, работают ли в клинике.

### 2.8. Цена в разметке не соответствует витрине

**Критичность:** средняя

Страница мостовидных протезов:

```
// Разметка
"offers": [ { "@type": "Offer", "price": 17000, "priceCurrency": "RUB",
              "availability": "https://schema.org/InStock" } ]
 
// Видимая таблица цен на той же странице
Мостовидные протезы (в зависимости от количества зубов)      от 17 000 ₽
```

Почему это ошибка. В разметке цена заявлена как точная (17 000), на странице — как минимальная («от 17 000»). Это расхождение видимого и размеченного: разметка обещает фиксированную цену, которой на сайте нет. Корректно передавать диапазон через AggregateOffer с lowPrice либо через priceSpecification с minPrice.

**Отдельно:** по сайту уже зафиксированы расхождения цен между страницами на одну услугу (ICON 6 500 / 9 000 ₽, гингивопластика 2 500 / 10 000 ₽). Пока они не устранены, автоматический перенос цены в разметку будет тиражировать ошибку.

### 2.9. HTML-сущности внутри JSON-LD

**Критичность:** низкая

```
"description": "...боли, которая усиливается&hellip;"           // статья
"description": "...фиксируется на опорные зубы по краям&hellip;"  // услуга
```

Почему это ошибка. &hellip; — это HTML-сущность. Внутри JSON-LD она не раскрывается и попадает в данные буквально, вместе с амперсандом и точкой с запятой. Причина: в шаблоне используется get_the_excerpt() без html_entity_decode(). Нужен символ «…».

### 2.10. Статьи не размечены как медицинский контент

**Критичность:** средняя

Статьи выводятся как обычный Article. Отсутствуют: тип MedicalWebPage у страницы, поле specialty, поле reviewedBy (кто проверил), поле lastReviewed (дата последней проверки). Для медицинской тематики это стандартный набор, подтверждающий экспертную проверку материала.

### 2.11. Разметка расходится с тем, что видит пользователь

**Критичность:** низкая

- В BreadcrumbList корректно три уровня (Главная → Статьи → Заголовок), а на странице визуально выводится только последний элемент.
- Даты публикации и обновления есть в разметке, но на странице не выводятся вообще.
- Автор в разметке есть, видимой подписи автора на странице нет.

Правило поисковых систем: размеченное должно быть видно пользователю. Разметка без видимого аналога в лучшем случае игнорируется, в худшем считается попыткой манипуляции.

### 2.12. Шум и мелкие несоответствия

**Критичность:** низкая

- На главной — 25 узлов Offer, где name и description совпадают дословно, без цены, без ссылки на страницу услуги. Пользы не несут, граф раздувают.
- medicalSpecialty записан по-разному: строкой "Dentistry" на главной и ссылкой "https://schema.org/Dentistry" на карточке врача.
- У врача указан priceRange: "бесплатно" — поле предназначено для ценового диапазона заведения, не для стоимости приёма.
- В Service на странице мостовидных протезов приложены изображения с подписями «Имплантация и протезирование, фото 1» и «Восстановление улыбки съёмными протезами, фото 1» — подписи не соответствуют услуге.
- Написание бренда по сайту встречается минимум в 8 вариантах: Дент-А-Мед, Дент-а-Мед, Дент-а-мед, Дента-А-Мед, Дента-А-мед, ДЕНТ-А-МЕД, Dent-A-Med, Dent-a-med.

## 3. Целевая архитектура

**Принцип: на странице остаётся один блок ld+json. Источником истины становится Yoast, тема дополняет его граф через фильтры, а не печатает собственный параллельный блок.**

Почему так, а не наоборот:

- Yoast уже корректно отдаёт WebPage, BreadcrumbList, WebSite, ImageObject и связывает их между собой — это не нужно переписывать;
- Yoast умеет отдавать Organization с постоянным @id, если его правильно настроить;
- всё, что умеет тема и не умеет Yoast (Service, цены, FAQ, врачи), добавляется в тот же граф тремя фильтрами;
- после этого дубли @id становятся технически невозможны — узел в графе один.

Соглашения об идентификаторах, единые для всего сайта:

| Сущность | @id | Тип |
| --- | --- | --- |
| Организация | `https://dentamed-sochi.ru/#organization` | ["Organization","Dentist"] |
| Сайт | `https://dentamed-sochi.ru/#website` | WebSite |
| Страница | `<канонический URL>` | ["WebPage","MedicalWebPage"] |
| Статья | `<URL>#article` | Article |
| Услуга | `<URL>#service` | Service |
| FAQ | `<URL>#faq` | FAQPage |
| Врач | `https://dentamed-sochi.ru/doctor/<slug>/#person` | Person |
| Главное изображение | `<URL>#primaryimage` | ImageObject |
| Хлебные крошки | `<URL>#breadcrumb` | BreadcrumbList |

**Важно:** идентификатор врача приводится к единому виду #person с типом Person. Существующий #physician с типом Physician выводится из употребления — Physician в схеме означает медицинскую организацию, а не человека, и не может быть автором статьи.

## 4. План работ по шагам

### Шаг 1. Инвентаризация и резервная копия

1. Сохранить текущий HTML пяти контрольных страниц (список в разделе 7) — для сравнения «до/после» и отката.
2. Найти в теме место вывода собственной схемы: поиск по строке application/ld+json в functions.php, inc/, template-parts/. Зафиксировать имена функций и хуков.
3. Выписать из этого кода всё, что будет перенесено: формирование FAQ, Service, Offer, списка врачей, изображений.

**Результат шага:** известно, какой файл и какая функция печатают блок 2, и что из него нужно сохранить.

### Шаг 2. Настройка Yoast как организации

Yoast SEO → Настройки → Представление сайта:

- Сайт представляет: Организация (сейчас — Человек, из-за чего появляется admin_site);
- Название организации: Дент-А-Мед (каноническое написание, строго одно);
- Логотип: загрузить, размер не менее 112×112 px;
- Заполнить телефон, адрес, профили организации (sameAs): Яндекс Карты, 2ГИС, Telegram, WhatsApp.

**Проверка:** после сохранения на любой странице в блоке Yoast должен появиться узел Organization с @id https://dentamed-sochi.ru/#organization, а узел Person admin_site — исчезнуть.

### Шаг 3. Поле «Автор / проверил» в админке

Добавить для типа записи «Статья» поле связи с карточкой врача (ACF Post Object или register_meta):

```
Имя поля: dm_reviewer
Тип:       связь с записью CPT doctor (не текст, не строка)
Обяз.:     нет (если пусто — автором остаётся организация)
```

### Шаг 4. Унификация идентификатора врача

В шаблоне карточки врача (single-doctor.php или соответствующая функция схемы) заменить вывод:

```
// БЫЛО
{ "@type": "ProfilePage", "@id": ".../#profilepage",
  "mainEntity": { "@type": "Physician", "@id": ".../#physician", ... } }
 
// СТАЛО
{ "@type": "ProfilePage", "@id": ".../#profilepage",
  "mainEntity": { "@id": ".../#person" } }
 
{ "@type": "Person",
  "@id": "https://dentamed-sochi.ru/doctor/<slug>/#person",
  "name": "Эмексузян Ашот Сергеевич",
  "url":  "https://dentamed-sochi.ru/doctor/<slug>/",
  "jobTitle": "Главный врач клиники, стоматолог-ортопед, хирург",
  "worksFor": { "@id": "https://dentamed-sochi.ru/#organization" },
  "knowsAbout": ["Протезирование зубов", "Имплантация зубов"],
  "image": { "@type": "ImageObject", "contentUrl": "..." } }
```

Поле priceRange у врача удалить. На страницах услуг ссылки на врачей также перевести с #physician на #person.

### Шаг 5. Фильтры Yoast в functions.php

Код ниже закрывает проблемы 3.2, 3.3, 3.9, 3.10 и переносит FAQ из блока темы.

```
/**
 * Возвращает @id врача-автора для текущей записи или false.
 */
function dm_reviewer_id() {
    if ( ! is_singular( array( 'post' ) ) ) {
        return false;
    }
    $doctor_id = (int) get_post_meta( get_the_ID(), 'dm_reviewer', true );
    if ( ! $doctor_id ) {
        return false;
    }
    return trailingslashit( get_permalink( $doctor_id ) ) . '#person';
}
 
/**
 * 3.2 + 3.3: автор статьи — врач, а не admin_site и не заголовок.
 * 3.9: description без HTML-сущностей.
 */
add_filter( 'wpseo_schema_article', function ( $data ) {
    $rid = dm_reviewer_id();
    if ( $rid ) {
        $data['author']     = array( '@id' => $rid );
        $data['reviewedBy'] = array( '@id' => $rid );
    } else {
        $data['author'] = array( '@id' => home_url( '/#organization' ) );
    }
    if ( ! empty( $data['description'] ) ) {
        $data['description'] = html_entity_decode(
            wp_strip_all_tags( $data['description'] ), ENT_QUOTES, 'UTF-8'
        );
    }
    return $data;
} );
 
/**
 * 3.10: страница статьи — медицинская.
 */
add_filter( 'wpseo_schema_webpage', function ( $data ) {
    if ( ! is_singular( array( 'post' ) ) ) {
        return $data;
    }
    $data['@type']        = array( 'WebPage', 'MedicalWebPage' );
    $data['specialty']    = 'https://schema.org/Dentistry';
    $data['lastReviewed'] = get_the_modified_date( 'c' );
    $rid = dm_reviewer_id();
    if ( $rid ) {
        $data['reviewedBy'] = array( '@id' => $rid );
    }
    return $data;
} );
 
/**
 * Добавляем в граф узел врача и FAQ, перенесённые из блока темы.
 */
add_filter( 'wpseo_schema_graph', function ( $graph, $context ) {
    $rid = dm_reviewer_id();
    if ( $rid ) {
        $doctor_id = (int) get_post_meta( get_the_ID(), 'dm_reviewer', true );
        $graph[] = array(
            '@type'    => 'Person',
            '@id'      => $rid,
            'name'     => get_the_title( $doctor_id ),
            'url'      => get_permalink( $doctor_id ),
            'jobTitle' => get_post_meta( $doctor_id, 'dm_job_title', true ),
            'worksFor' => array( '@id' => home_url( '/#organization' ) ),
            'image'    => array(
                '@type'      => 'ImageObject',
                'contentUrl' => get_the_post_thumbnail_url( $doctor_id, 'full' ),
            ),
        );
    }
 
    // FAQ переносится из старого блока темы без изменений состава
    $faq = dm_get_faq_items();  // существующая функция темы
    if ( ! empty( $faq ) ) {
        $graph[] = array(
            '@type'      => 'FAQPage',
            '@id'        => get_permalink() . '#faq',
            'isPartOf'   => array( '@id' => get_permalink() ),
            'mainEntity' => $faq,
        );
    }
    return $graph;
}, 10, 2 );
```

**Важно:** фильтры добавляются в functions.php дочерней темы или в отдельный mu-plugin, чтобы не потерять их при обновлении темы.

### Шаг 6. Отключение собственного блока темы

После того как фильтры из шага 5 заработали и FAQ попал в граф Yoast, убрать вывод второго блока.

- Вывод отключить, но код не удалять — закомментировать до завершения приёмки, чтобы был быстрый откат.
- Если блок печатается через add_action('wp_head', ...), достаточно снять хук.
- После отключения на странице должен остаться ровно один тег <script type="application/ld+json">.

### Шаг 7. Страницы услуг

Тем же механизмом, отдельной веткой в тех же фильтрах:

1. Через wpseo_schema_webpage: тип страницы ["WebPage","MedicalWebPage"], добавить specialty и lastReviewed. Отдельный узел с @id ...#webpage не создавать.
2. Через wpseo_schema_graph добавить Service с @id <URL>#service и обязательными ссылками, а не копиями объектов:

```
$graph[] = array(
    '@type'            => 'Service',
    '@id'              => get_permalink() . '#service',
    'name'             => get_the_title(),
    'url'              => get_permalink(),
    'serviceType'      => get_the_title(),
    'provider'         => array( '@id' => home_url( '/#organization' ) ),  // ссылкой
    'mainEntityOfPage' => array( '@id' => get_permalink() ),
    'areaServed'       => array( '@type' => 'City', 'name' => 'Сочи' ),
    'offers'           => dm_service_offers(),   // см. ниже
);
```

3. Цены (3.8). Если на витрине стоит «от N ₽» — отдавать диапазон, а не точное значение:

```
// Для «от 17 000 ₽»
"offers": {
  "@type": "AggregateOffer",
  "priceCurrency": "RUB",
  "lowPrice": 17000,
  "offerCount": 1,
  "availability": "https://schema.org/InStock",
  "url": "https://dentamed-sochi.ru/protezirovanie-zubov/mostovidnye-zubnye-protezy/"
}
 
// Для фиксированной цены
"offers": { "@type": "Offer", "price": 17000, "priceCurrency": "RUB",
            "availability": "https://schema.org/InStock", "url": "..." }
```

Источник цены — та же запись, из которой строится видимая таблица цен. Хардкод цен в шаблоне схемы недопустим: именно он порождает расхождения.

4. Врачей вывести как Person (шаг 4) и связать: в MedicalWebPage добавить reviewedBy со ссылками на их @id.

### Шаг 8. Доработки фронта

- Вывести полные хлебные крошки (Главная → Раздел → Заголовок), состав обязан совпадать с BreadcrumbList.
- На карточке врача — специализация и стаж текстом, они же в jobTitle и knowsAbout.

### Шаг 9. Чистка

- Страницу /author/admin_site/ закрыть: Yoast → Расширенные → Архивы авторов → отключить; либо noindex + 301 на /o-klinike/.
- Отображаемое имя пользователя admin_site изменить, чтобы оно не попадало в публичные данные.
- Удалить с главной 25 пустых узлов Offer либо дополнить их ценой и ссылкой на страницу услуги.
- Привести medicalSpecialty к единому виду https://schema.org/Dentistry.
- Удалить priceRange у врача.
- Исправить подписи изображений в Service — они должны относиться к своей услуге.
- Привести написание бренда к одному варианту: Дент-А-Мед. Остальные написания можно вынести в alternateName организации.

## 5. Эталонный граф статьи после правок

Один блок на странице. Пример для /bolit-zub-pod-mostom/ — этот результат является критерием приёмки.

```
{
  "@context": "https://schema.org",
  "@graph": [
    { "@type": ["Organization","Dentist"],
      "@id": "https://dentamed-sochi.ru/#organization",
      "name": "Дент-А-Мед",
      "alternateName": ["Стоматологическая клиника Дент-А-Мед в Сочи"],
      "url": "https://dentamed-sochi.ru/",
      "logo": { "@id": "https://dentamed-sochi.ru/#logo" },
      "telephone": "+7 (988) 410-07-07",
      "email": "stomatologia-sochi@mail.ru",
      "address": { "@type": "PostalAddress",
                   "streetAddress": "ул. Советская, д. 65, 2 этаж",
                   "addressLocality": "Сочи",
                   "addressRegion": "Краснодарский край",
                   "postalCode": "354000", "addressCountry": "RU" },
      "medicalSpecialty": "https://schema.org/Dentistry",
      "openingHoursSpecification": [ { "@type": "OpeningHoursSpecification",
          "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],
          "opens": "09:00", "closes": "19:00" } ],
      "sameAs": ["https://t.me/+79881489918","https://wa.me/79884100707"] },
 
    { "@type": "WebSite", "@id": "https://dentamed-sochi.ru/#website",
      "url": "https://dentamed-sochi.ru/", "name": "Дент-А-Мед",
      "publisher": { "@id": "https://dentamed-sochi.ru/#organization" },
      "inLanguage": "ru-RU" },
 
    { "@type": "ImageObject",
      "@id": "https://dentamed-sochi.ru/bolit-zub-pod-mostom/#primaryimage",
      "contentUrl": ".../uploads/2026/04/bolit-zub-pod-mostom.jpg",
      "caption": "Причины боли зуба под мостом" },
 
    { "@type": "BreadcrumbList",
      "@id": "https://dentamed-sochi.ru/bolit-zub-pod-mostom/#breadcrumb",
      "itemListElement": [
        { "@type":"ListItem","position":1,"name":"Главная","item":"https://dentamed-sochi.ru/" },
        { "@type":"ListItem","position":2,"name":"Статьи","item":".../category/stati/" },
        { "@type":"ListItem","position":3,"name":"Болит зуб под мостом" } ] },
 
    { "@type": ["WebPage","MedicalWebPage"],
      "@id": "https://dentamed-sochi.ru/bolit-zub-pod-mostom/",
      "url": "https://dentamed-sochi.ru/bolit-zub-pod-mostom/",
      "name": "Болит зуб под мостом: причины, симптомы и что делать",
      "isPartOf": { "@id": "https://dentamed-sochi.ru/#website" },
      "primaryImageOfPage": { "@id": ".../bolit-zub-pod-mostom/#primaryimage" },
      "breadcrumb": { "@id": ".../bolit-zub-pod-mostom/#breadcrumb" },
      "specialty": "https://schema.org/Dentistry",
      "reviewedBy": { "@id": ".../doctor/jemeksuzjan-ashot-sergeevich/#person" },
      "lastReviewed": "2026-09-24",
      "datePublished": "2026-04-14T14:10:16+03:00",
      "dateModified": "2026-09-24T13:54:17+03:00",
      "inLanguage": "ru-RU" },
 
    { "@type": "Article",
      "@id": "https://dentamed-sochi.ru/bolit-zub-pod-mostom/#article",
      "isPartOf": { "@id": "https://dentamed-sochi.ru/bolit-zub-pod-mostom/" },
      "mainEntityOfPage": { "@id": "https://dentamed-sochi.ru/bolit-zub-pod-mostom/" },
      "headline": "Болит зуб под мостом",
      "description": "Причины боли под зубным мостом, опасные симптомы, что можно
                      сделать до приёма и как стоматолог лечит проблему.",
      "author":     { "@id": ".../doctor/jemeksuzjan-ashot-sergeevich/#person" },
      "reviewedBy": { "@id": ".../doctor/jemeksuzjan-ashot-sergeevich/#person" },
      "publisher":  { "@id": "https://dentamed-sochi.ru/#organization" },
      "image": { "@id": ".../bolit-zub-pod-mostom/#primaryimage" },
      "datePublished": "2026-04-14T14:10:16+03:00",
      "dateModified": "2026-09-24T13:54:17+03:00",
      "articleSection": ["Протезирование зубов","Статьи"],
      "inLanguage": "ru-RU" },
 
    { "@type": "Person",
      "@id": "https://dentamed-sochi.ru/doctor/jemeksuzjan-ashot-sergeevich/#person",
      "name": "Эмексузян Ашот Сергеевич",
      "url": "https://dentamed-sochi.ru/doctor/jemeksuzjan-ashot-sergeevich/",
      "jobTitle": "Главный врач клиники, стоматолог-ортопед, хирург",
      "worksFor": { "@id": "https://dentamed-sochi.ru/#organization" },
      "knowsAbout": ["Протезирование зубов","Имплантация зубов"],
      "image": { "@type": "ImageObject", "contentUrl": ".../ashot_600x636.jpg" } },
 
    { "@type": "FAQPage",
      "@id": "https://dentamed-sochi.ru/bolit-zub-pod-mostom/#faq",
      "isPartOf": { "@id": "https://dentamed-sochi.ru/bolit-zub-pod-mostom/" },
      "mainEntity": [
        { "@type": "Question",
          "name": "К какому врачу идти, если заболел зуб под мостом?",
          "acceptedAnswer": { "@type": "Answer", "text": "..." } } ] }
  ]
}
```

## 6. Приёмка и проверка

Контрольные URL:

| URL | Что проверяем |
| --- | --- |
| /bolit-zub-pod-mostom/ | Статья с врачом в поле: автор, reviewedBy, MedicalWebPage, FAQ |
| /bolit-zub-pod-vremennoj-koronkoj/ | Вторая статья — тот же результат, не единичная правка |
| /kak-uhazhivat-za-zubnym-mostom/ | Статья без заполненного поля: автор = организация, не admin_site |
| /protezirovanie-zubov/mostovidnye-zubnye-protezy/ | Услуга: один узел страницы, Service, цена «от», врачи связаны |
| /protezirovanie-zubov/ | Родительская страница услуг |
| /doctor/jemeksuzjan-ashot-sergeevich/ | `Карточка врача: Person с @id .../#person` |
| / | `Главная: Organization с @id /#organization` |

Чек-лист (каждый пункт — да/нет):

- На странице ровно один тег <script type="application/ld+json">.
- В графе ровно один узел Article, один узел страницы, один узел Organization.
- Article.author указывает на .../doctor/<slug>/#person, и такой узел в графе присутствует.
- Узел Person врача совпадает по @id с узлом на карточке врача.
- В исходном коде страницы отсутствуют строки: admin_site, &hellip;, #webpage, #physician.
- Название организации во всех узлах написано одинаково.
- Цена в offers совпадает с видимой таблицей цен; при «от N» используется AggregateOffer.lowPrice.
- Количество вопросов в FAQPage совпадает с количеством вопросов в аккордеоне на странице.
- Хлебные крошки на странице отображаются полностью и совпадают с BreadcrumbList.
- Под заголовком статьи видна подпись автора и дата обновления.
- /author/admin_site/ отдаёт noindex или 301.

Инструменты проверки:

| Инструмент | Критерий «принято» |
| --- | --- |
| validator.schema.org | Ошибок нет. Предупреждения допустимы только по необязательным полям |
| search.google.com/test/rich-results | Определяются Article и Breadcrumb. Нет сообщений<br>о дублирующихся полях |
| Яндекс.Вебмастер → Инструменты →<br>Валидатор микроразметки | Блок распознан, автор и даты на месте |
| Просмотр исходного кода<br>(Ctrl+U) + поиск | Строк из чек-листа выше нет |

После выкатки: переобход контрольных страниц в Яндекс.Вебмастере и Google Search Console, через 2–3 недели — проверка отчёта по структурированным данным на отсутствие ошибок.

## 7. Правила на будущее

1. Один @id — одна сущность. Два узла с одинаковым @id в одном документе недопустимы.
2. Одна страница — один узел страницы с @id, равным каноническому URL. Никаких параллельных #webpage.
3. Связи выражаются ссылкой { "@id": "..." }, а не повторным описанием объекта.
4. В разметке только то, что есть на странице: FAQ = аккордеон, цена = таблица цен, дата = видимая дата.
5. Никаких HTML-сущностей и тегов в текстовых полях (исключение — acceptedAnswer.text, где допустим ограниченный HTML).
6. Служебные учётные записи не попадают в публичные данные.
7. Любая новая схема добавляется через фильтры Yoast, а не отдельным блоком ld+json.
