
$(function () {
    $('.faq-answer').hide();

    // Show the initially open FAQ.
    $('.faq-item.open .faq-answer').show();

    $(document).on('click', '.faq-trigger', function () {
        const $currentItem = $(this).closest('.faq-item');
        const isCurrentlyOpen = $currentItem.hasClass('open');

        // Close every FAQ.
        $('.faq-item').removeClass('open');
        $('.faq-answer').stop(true, true).slideUp(200);

        // Open the selected FAQ if it was previously closed.
        if (!isCurrentlyOpen) {
            $currentItem.addClass('open');
            $currentItem.find('.faq-answer').stop(true, true).slideDown(200);
        }
    });
});
