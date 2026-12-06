/*
 * Desktop dropdown menus.
 * Stands in for Weebly's hosted flyout script: submenus are cloned into a
 * #wsite-menus container on <body> (which the theme CSS styles), placed under
 * the hovered top-level item, and nested menus open to the right.
 */
jQuery(function ($) {
  var $holder = $('<div id="wsite-menus"></div>').appendTo('body');
  var HIDE_DELAY = 300;

  $('.desktop-nav .wsite-menu-default > li.wsite-menu-item-wrap').each(function () {
    var $li = $(this);
    var $source = $li.children('.wsite-menu-wrap');
    if (!$source.length) return;

    var $wrap = $source.clone().css({ position: 'absolute', display: 'none' }).appendTo($holder);
    var timer = null;

    // Nested menus open to the right of their parent item.
    $wrap.find('li.wsite-menu-subitem-wrap').css('position', 'relative').each(function () {
      var $item = $(this);
      var $sub = $item.children('.wsite-menu-wrap');
      if (!$sub.length) return;
      $item.on('mouseenter', function () {
        $sub.css({ position: 'absolute', left: $item.outerWidth(), top: -1 }).stop(true, true).fadeIn(150);
      }).on('mouseleave', function () {
        $sub.stop(true, true).fadeOut(150);
      });
    });

    function show() {
      clearTimeout(timer);
      var off = $li.offset();
      $wrap.css({ left: off.left, top: off.top + $li.outerHeight() }).stop(true, true).fadeIn(150);
    }
    function hide() {
      clearTimeout(timer);
      timer = setTimeout(function () { $wrap.stop(true, true).fadeOut(150); }, HIDE_DELAY);
    }

    $li.on('mouseenter', show).on('mouseleave', hide);
    $wrap.on('mouseenter', show).on('mouseleave', hide);
  });
});
