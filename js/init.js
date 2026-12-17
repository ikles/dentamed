$(document).ready(function ($) {
  $('.wpcf7-tel').mask('+7 (999) 999-9999');

  $(document).on('click', '.js_open_popup', function (e) {
    e.preventDefault();
    const id = $(this).attr('href');
    const $popup = $(id);

    // Сохраняем оригинальный src iframe
    const $iframe = $popup.find('iframe');
    $iframe.data('original-src', $iframe.attr('src'));

    // Получаем значение из data-name (если есть)
    const dataName = $(this).data('name') || $(this).attr('data-name');

    // Получаем значение из data-titlecheng (если есть)
    const dataTitleCheng = $(this).data('titlecheng') || $(this).attr('data-titlecheng');

    // Заполняем поля формы
    const $urlInput = $popup.find('input[name="urlinput"]');
    const $titleInput = $popup.find('input[name="titleinput"]');

    if ($urlInput.length) {
      $urlInput.val(window.location.href);
    }

    if ($titleInput.length && dataName) {
      $titleInput.val(dataName);
    }

    // Изменяем заголовок попапа если есть data-titlecheng
    const $titleElement = $popup.find('.popup-form-name');
    if ($titleElement.length) {
      // Сохраняем текущий текст как оригинальный ПЕРЕД изменением
      if (!$popup.data('original-title')) {
        $popup.data('original-title', $titleElement.html());
      }

      // Меняем заголовок если есть data-titlecheng
      if (dataTitleCheng) {
        $titleElement.text(dataTitleCheng);
      } else {
        // Если data-titlecheng нет, показываем оригинальный заголовок
        const originalTitle = $popup.data('original-title');
        if (originalTitle) {
          $titleElement.html(originalTitle);
        }
      }
    }

    $popup.addClass('active');
    $('.popup-bg').addClass('active');
  });

  $('.popup-bg,.popup-close').click(function () {
    const $activePopup = $('.popup.active');
    const $iframe = $activePopup.find('iframe');

    // Останавливаем видео
    $iframe.attr('src', $iframe.attr('src'));

    // Очищаем поля при закрытии попапа
    const $urlInput = $activePopup.find('input[name="urlinput"]');
    const $titleInput = $activePopup.find('input[name="titleinput"]');

    if ($urlInput.length) {
      $urlInput.val('');
    }

    if ($titleInput.length) {
      $titleInput.val('');
    }

    // Восстанавливаем оригинальный заголовок при закрытии
    const $titleElement = $activePopup.find('.popup-form-name');
    const originalTitle = $activePopup.data('original-title');
    if ($titleElement.length && originalTitle) {
      $titleElement.html(originalTitle);
    }

    $('.popup').removeClass('active');
    $('.popup-bg').removeClass('active');
    $('.popup-form').removeClass('active');
  });

  $(window).on('scroll', function () {
    if ($('.popup').hasClass('active')) {
      const $activePopup = $('.popup.active');
      const $iframe = $activePopup.find('iframe');

      // Останавливаем видео
      $iframe.attr('src', $iframe.attr('src'));

      // Восстанавливаем оригинальный заголовок
      const $titleElement = $activePopup.find('.popup-form-name');
      const originalTitle = $activePopup.data('original-title');
      if ($titleElement.length && originalTitle) {
        $titleElement.html(originalTitle);
      }

      $('.popup').removeClass('active');
      $('.popup-bg').removeClass('active');
    }
  });
  $('[data-svg]')
    .not('loaded')
    .each(function () {
      var $i = $(this).addClass('loaded');

      $.get(
        $i.data('svg'),
        function (data) {
          var $svg = $(data).find('svg');

          $svg.attr('class', $i.attr('class'));
          $i.replaceWith($svg);
        },
        'xml',
      );
    });
  $('#screen-slider').slick({
    arrows: true,
    dots: true,
    fade: true,
    infinite: true,
    autoplay: false,
    nextArrow: '.screen .next',
    prevArrow: '.screen .prev',
    autoplaySpeed: 12000,
    speed: 500,
    adaptiveHeight: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    variableWidth: false,
    appendDots: $('.screen-slider-dot'),
    responsive: [
      {
        breakpoint: 992,
        settings: {
          slidesToShow: 1,
        },
      },
      {
        breakpoint: 767,
        settings: {
          arrows: false,
          slidesToShow: 1,
        },
      },
    ],
  });
  //слайдер видео с врачом
  $('.blog-category-slider').slick({
    arrows: false,
    dots: true,
    fade: false,
    infinite: true,
    autoplay: false,
    nextArrow: '.staff-next',
    prevArrow: '.staff-prev',
    autoplaySpeed: 12000,
    speed: 500,
    adaptiveHeight: true,
    slidesToShow: 4,
    slidesToScroll: 1,
    variableWidth: false,
    responsive: [
      {
        breakpoint: 992,
        settings: {
          slidesToShow: 2,
        },
      },
      {
        breakpoint: 766,
        settings: {
          slidesToShow: 1,
        },
      },
    ],
  });

  $('.home-sale-slider').slick({
    arrows: false,
    dots: true,
    fade: false,
    infinite: true,
    autoplay: false,
    nextArrow: '.staff-next',
    prevArrow: '.staff-prev',
    autoplaySpeed: 12000,
    speed: 500,
    adaptiveHeight: true,
    slidesToShow: 3,
    slidesToScroll: 1,
    variableWidth: false,
    responsive: [
      {
        breakpoint: 992,
        settings: {
          slidesToShow: 2,
        },
      },
      {
        breakpoint: 766,
        settings: {
          slidesToShow: 1,
        },
      },
    ],
  });
  $('.about-slider').slick({
    arrows: true,
    dots: false,
    fade: false,
    infinite: true,
    autoplay: false,
    nextArrow: '.about-next',
    prevArrow: '.about-prev',
    autoplaySpeed: 12000,
    speed: 500,
    adaptiveHeight: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    variableWidth: false,
    responsive: [
      {
        breakpoint: 992,
        settings: {
          slidesToShow: 2,
        },
      },
      {
        breakpoint: 550,
        settings: {
          slidesToShow: 1,
        },
      },
    ],
  });
  $('.last-blog-slider').slick({
    arrows: false,
    dots: true,
    fade: false,
    infinite: true,
    autoplay: false,
    nextArrow: '.staff-next',
    prevArrow: '.staff-prev',
    autoplaySpeed: 12000,
    speed: 500,
    adaptiveHeight: true,
    slidesToShow: 3,
    slidesToScroll: 1,
    variableWidth: false,
    responsive: [
      {
        breakpoint: 992,
        settings: {
          slidesToShow: 2,
        },
      },
      {
        breakpoint: 550,
        settings: {
          slidesToShow: 1,
        },
      },
    ],
  });
  $('.work-slider').slick({
    arrows: true,
    dots: false,
    fade: false,
    infinite: true,
    autoplay: false,
    nextArrow: '.work-slider-next',
    prevArrow: '.work-slider-prev',
    autoplaySpeed: 12000,
    speed: 500,
    adaptiveHeight: true,
    slidesToShow: 4,
    slidesToScroll: 1,
    variableWidth: false,
    responsive: [
      {
        breakpoint: 992,
        settings: {
          arrows: false,
          dots: true,
          slidesToShow: 3,
        },
      },
      {
        breakpoint: 550,
        settings: {
          arrows: false,
          dots: true,
          slidesToShow: 2,
        },
      },
    ],
  });
  $('.open-menu-service').click(function (e) {
    e.preventDefault();
    $('.menu-service').toggle('');
  });
  $('.open-menu').click(function () {
    buildPanelMenu();
    $('body').addClass('oh');
    $('.panel').addClass('active');
  });
  $('.panel-close').click(function () {
    $('body').removeClass('oh');
    $('.panel').removeClass('active');
  });

  $('.accordion-item .title').on('click', function () {
    var $accordionItem = $(this).parents('.accordion-item');
    var $info = $accordionItem.find('.txt');

    if ($accordionItem.hasClass('active')) {
      $accordionItem.removeClass('active');
      $info.slideUp();
    } else {
      $accordionItem.addClass('active');
      $info.stop(true, true).slideDown();
      $accordionItem
        .siblings('.active')
        .removeClass('active')
        .children('.txt')
        .stop(true, true)
        .slideUp();
    }
  });

  $('.staff-slider').slick({
    arrows: false,
    dots: true,
    fade: false,
    infinite: true,
    autoplay: false,
    nextArrow: '.staff-next',
    prevArrow: '.staff-prev',
    autoplaySpeed: 12000,
    speed: 500,
    adaptiveHeight: true,
    slidesToShow: 3,
    slidesToScroll: 1,
    variableWidth: false,
    responsive: [
      {
        breakpoint: 992,
        settings: {
          slidesToShow: 2,
        },
      },
      {
        breakpoint: 766,
        settings: {
          slidesToShow: 1,
        },
      },
    ],
  });
  $('.work-row-slider').slick({
    arrows: false,
    dots: true,
    fade: false,
    infinite: true,
    autoplay: false,
    autoplaySpeed: 12000,
    speed: 500,
    adaptiveHeight: true,
    slidesToShow: 4,
    slidesToScroll: 1,
    variableWidth: false,
    responsive: [
      {
        breakpoint: 992,
        settings: {
          slidesToShow: 2,
        },
      },
      {
        breakpoint: 766,
        settings: {
          slidesToShow: 1,
        },
      },
    ],
  });
  if ($(window).width() < 992) {
    $('.doctor-diplom-row').slick({
      arrows: false,
      dots: true,
      fade: false,
      infinite: true,
      autoplay: false,
      autoplaySpeed: 12000,
      speed: 500,
      adaptiveHeight: true,
      slidesToShow: 3,
      slidesToScroll: 1,
      variableWidth: false,
      responsive: [
        {
          breakpoint: 766,
          settings: {
            slidesToShow: 3,
          },
        },
        {
          breakpoint: 550,
          settings: {
            slidesToShow: 2,
          },
        },
      ],
    });
    $('.staff-row').slick({
      arrows: false,
      dots: true,
      fade: false,
      infinite: true,
      autoplay: false,
      nextArrow: '.staff-next',
      prevArrow: '.staff-prev',
      autoplaySpeed: 12000,
      speed: 500,
      adaptiveHeight: true,
      slidesToShow: 2,
      slidesToScroll: 1,
      variableWidth: false,
      responsive: [
        {
          breakpoint: 766,
          settings: {
            slidesToShow: 1,
          },
        },
        {
          breakpoint: 550,
          settings: {
            slidesToShow: 1,
          },
        },
      ],
    });
    $('.work-row').slick({
      arrows: false,
      dots: true,
      fade: false,
      infinite: true,
      autoplay: false,
      autoplaySpeed: 12000,
      speed: 500,
      adaptiveHeight: true,
      slidesToShow: 2,
      slidesToScroll: 1,
      variableWidth: false,
      responsive: [
        {
          breakpoint: 766,
          settings: {
            slidesToShow: 2,
          },
        },
        {
          breakpoint: 550,
          settings: {
            slidesToShow: 1,
          },
        },
      ],
    });
    $('.reviews-row').slick({
      arrows: false,
      dots: true,
      fade: false,
      infinite: true,
      autoplay: false,
      autoplaySpeed: 12000,
      speed: 500,
      adaptiveHeight: true,
      slidesToShow: 2,
      slidesToScroll: 1,
      variableWidth: false,
      responsive: [
        {
          breakpoint: 766,
          settings: {
            slidesToShow: 1,
          },
        },
        {
          breakpoint: 550,
          settings: {
            slidesToShow: 1,
          },
        },
      ],
    });
    $('.document-row').slick({
      arrows: false,
      dots: true,
      fade: false,
      infinite: true,
      autoplay: false,
      autoplaySpeed: 12000,
      speed: 500,
      adaptiveHeight: true,
      slidesToShow: 2,
      slidesToScroll: 1,
      variableWidth: false,
      responsive: [
        {
          breakpoint: 766,
          settings: {
            slidesToShow: 2,
          },
        },
        {
          breakpoint: 550,
          settings: {
            slidesToShow: 2,
          },
        },
      ],
    });
  }
  $('.splitpic-horizontal .splitpic-images').each(function (i, v) {
    var sp = new SplitPic(v);
  });
});

/**
 * Мобильное меню собирается из разметки ПК-меню (.main-menu + .menu-service),
 * чтобы не дублировать список ссылок в коде. Разметка выдаётся в том виде,
 * который ожидают стили .panel-menu.
 */
function buildPanelMenu() {
  var $panel = $('.panel-menu');

  if (!$panel.length || $panel.data('built')) {
    return;
  }

  var $source = $('.main-menu > ul');

  if (!$source.length) {
    return;
  }

  function makeLink(href, title) {
    var $a = $('<a></a>').text(title);
    if (href && href !== '#') {
      $a.attr('href', href);
    }
    return $a;
  }

  function makeItem(href, title, $children) {
    var $li = $('<li></li>').append(makeLink(href, title));
    if ($children && $children.children().length) {
      $li.addClass('menu-item-has-children').append($children);
    }
    return $li;
  }

  // Список услуг из выпадающего блока ПК-меню:
  // li.lvl-1 — раздел, следующие за ним li без lvl-1 — его дочерние страницы.
  function buildServicesList() {
    var $list = $('<ul></ul>');
    var withChildren = [];
    var plain = [];
    var $current = null;
    var currentHref = '';
    var currentTitle = '';

    function flush() {
      if (!$current) {
        return;
      }
      var hasChildren = $current.children().length > 0;
      var $item = makeItem(currentHref, currentTitle, hasChildren ? $current : null);
      // разделы с подпунктами идут первыми, одиночные ссылки — ниже
      (hasChildren ? withChildren : plain).push($item);
      $current = null;
    }

    $('.menu-service .menu-service-item > ul > li').each(function () {
      var $li = $(this);
      var $a = $li.children('a').first();

      if (!$a.length) {
        return;
      }

      var href = $a.attr('href') || '';
      var title = $.trim($a.text());

      if ($li.hasClass('lvl-1')) {
        flush();
        currentHref = href;
        currentTitle = title;
        $current = $('<ul></ul>');
        return;
      }

      if ($current) {
        if (!$current.children().length) {
          // первым пунктом — ссылка на сам раздел
          $current.append($('<li></li>').append(makeLink(currentHref, currentTitle)));
        }
        $current.append($('<li></li>').append(makeLink(href, title)));
      }
    });

    flush();

    $list.append(withChildren).append(plain);

    return $list;
  }

  var $result = $('<ul></ul>');

  $source.children('li').each(function () {
    var $li = $(this);
    var $a = $li.children('a').first();
    var $sub = $li.children('ul').first();

    // Пункт «Услуги»
    if ($a.hasClass('open-menu-service')) {
      $result.append(
        makeItem(
          $panel.data('services-url') || $a.attr('href') || '',
          $.trim($a.text()) || 'Услуги',
          buildServicesList(),
        ),
      );
      return;
    }

    var title = $a.length
      ? $.trim($a.text())
      : $.trim($li.children('span').first().clone().children().remove().end().text());
    var href = $a.length ? $a.attr('href') || '' : '';

    var $children = null;

    if ($sub.length) {
      $children = $('<ul class="ml-20"></ul>');
      $sub.children('li').each(function () {
        var $childLink = $(this).children('a').first();
        if (!$childLink.length) {
          return;
        }
        $children.append(
          $('<li class="block"></li>').append(
            makeLink($childLink.attr('href') || '', $.trim($childLink.text())),
          ),
        );
      });

      // если у пункта нет собственной ссылки — ведём на первую дочернюю
      if (!href) {
        href = $children.find('a').first().attr('href') || '';
      }
    }

    $result.append(makeItem(href, title, $children));
  });

  $panel.empty().append($result).data('built', true);
}

$(document).ready(function () {
  $(document).on('click', '.panel-menu li.menu-item-has-children > a', function () {
    $(this).removeAttr('href');
    var element = $(this).parent('li');
    if (element.hasClass('open')) {
      element.removeClass('open');
      element.find('li').removeClass('open');
      element.find('ul').slideUp();
    } else {
      element.addClass('open');
      element.children('ul').slideDown();
      element.siblings('li').children('ul').slideUp();
      element.siblings('li').removeClass('open');
      element.siblings('li').find('li').removeClass('open');
      element.siblings('li').find('ul').slideUp();
    }
  });
});
