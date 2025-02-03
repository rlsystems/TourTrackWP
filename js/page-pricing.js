jQuery(document).ready(function ($) {



    //faq expand/hide
    $(".pricing-questions__content__main__question-group__question").on("click", function (e) {
        e.preventDefault();
        let $this = $(this);
        $this.parent().find('.pricing-questions__content__main__question-group__answer').slideToggle(350);
        $this.parent().find('.plus-minus-toggle').toggleClass('plus-collapsed');
        $this.parent().find('.pricing-questions__content__main__question-group__question').toggleClass('active');

    });

});





