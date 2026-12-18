/* ==========================================================================
   AL-MUQADAM TAMEERAT — WP ADMIN COLOR PICKER & MEDIA UPLOADER
   ========================================================================== */
jQuery(function ($) {
  'use strict';

  // Color Picker
  if ($.fn.wpColorPicker) {
    $('.amt-color-picker').wpColorPicker();
  }

  // Live toggle switch label feedback (AMT Settings -> Features & Modules)
  $(document).on('change', '.amt-switch input[type="checkbox"]', function () {
    const $state = $(this).closest('.amt-switch').find('.amt-switch-state');
    $state.text(this.checked ? 'Enabled' : 'Disabled');
  });

  // Live theme color preset card selection (AMT Settings -> Branding & Colors)
  $(document).on('change', '.amt-preset-card input[type="radio"]', function () {
    $('.amt-preset-card').removeClass('is-selected');
    $(this).closest('.amt-preset-card').addClass('is-selected');
  });

  // Live opacity slider percentage badge (AMT Settings -> Hero Section)
  $(document).on('input change', '.amt-range-input', function () {
    $(this).closest('.amt-range-wrap').find('.amt-range-val').text(this.value + '%');
  });

  // Toggle Hero Video / YouTube fields based on Background Type
  function syncHeroBgFields() {
    const $select = $('#amt_opt_hero_bg_type');
    if (!$select.length) return;
    const mode = $select.val();
    $('.amt-hero-bg-field').each(function () {
      const target = $(this).data('bg-mode');
      $(this).toggle(target === mode);
    });
  }
  syncHeroBgFields();
  $(document).on('change', '#amt_opt_hero_bg_type', syncHeroBgFields);

  // Clear Media Field button
  $(document).on('click', '.amt-clear-media-btn', function (e) {
    e.preventDefault();
    $(this).closest('.amt-image-picker').find('.amt-image-url').val('');
  });

  // Video Uploader (Hero Background MP4 / WebM)
  $(document).on('click', '.amt-upload-video-btn', function (e) {
    e.preventDefault();
    const $wrap = $(this).closest('.amt-image-picker');
    const $input = $wrap.find('.amt-image-url');

    const frame = wp.media({
      title: 'Select or Upload Hero Background Video (MP4 / WebM)',
      button: { text: 'Use Selected Video' },
      library: { type: 'video' },
      multiple: false
    });

    frame.on('select', function () {
      const attachment = frame.state().get('selection').first().toJSON();
      $input.val(attachment.url);
    });

    frame.open();
  });

  // PDF / Document Uploader (Company Profile PDF)
  $(document).on('click', '.amt-upload-file-btn', function (e) {
    e.preventDefault();
    const $wrap = $(this).closest('.amt-image-picker');
    const $input = $wrap.find('.amt-image-url');

    const frame = wp.media({
      title: 'Upload or Select Company Profile PDF',
      button: { text: 'Use Selected PDF' },
      library: { type: 'application/pdf' },
      multiple: false
    });

    frame.on('select', function () {
      const attachment = frame.state().get('selection').first().toJSON();
      $input.val(attachment.url);
    });

    frame.open();
  });

  // Single Image Uploader (AMT Settings)
  $(document).on('click', '.amt-upload-image-btn', function (e) {
    e.preventDefault();
    const $wrap = $(this).closest('.amt-image-picker');
    const $input = $wrap.find('.amt-image-url');

    const frame = wp.media({
      title: 'Select Image',
      button: { text: 'Use Selected Image' },
      multiple: false
    });

    frame.on('select', function () {
      const attachment = frame.state().get('selection').first().toJSON();
      $input.val(attachment.url);
      let $thumb = $wrap.find('.amt-image-thumb');
      if (!$thumb.length) {
        $thumb = $('<img class="amt-image-thumb" alt="" />').appendTo($wrap);
      }
      $thumb.attr('src', attachment.url);
    });

    frame.open();
  });

  // Multi-Image Project Gallery Picker (Project Meta Box)
  function syncGalleryIds() {
    const ids = [];
    $('#amt-gallery-preview .amt-gallery-thumb').each(function () {
      ids.push($(this).data('id'));
    });
    $('#amt_project_gallery').val(ids.join(','));
  }

  $(document).on('click', '.amt-select-gallery-btn', function (e) {
    e.preventDefault();
    const frame = wp.media({
      title: 'Select Project Gallery Images',
      button: { text: 'Add to Gallery' },
      multiple: true
    });

    frame.on('select', function () {
      const selection = frame.state().get('selection');
      selection.each(function (attachment) {
        const data = attachment.toJSON();
        const url = data.sizes && data.sizes.thumbnail ? data.sizes.thumbnail.url : data.url;
        if (!$('#amt-gallery-preview .amt-gallery-thumb[data-id="' + data.id + '"]').length) {
          $('#amt-gallery-preview').append(
            '<div class="amt-gallery-thumb" data-id="' + data.id + '">' +
              '<img src="' + url + '" alt="" />' +
              '<button type="button" class="amt-remove-gallery-img" aria-label="Remove">&times;</button>' +
            '</div>'
          );
        }
      });
      syncGalleryIds();
    });

    frame.open();
  });

  $(document).on('click', '.amt-remove-gallery-img', function () {
    $(this).closest('.amt-gallery-thumb').remove();
    syncGalleryIds();
  });

  $(document).on('click', '.amt-clear-gallery-btn', function () {
    $('#amt-gallery-preview').empty();
    syncGalleryIds();
  });
});
