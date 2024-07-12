$(document).ready(function() {

    let star_raters = $('.star-rating');
    star_raters.each(function(index, star_rater) {
        $(star_rater).raty({
            starType: 'i',
            starOff: 'fa fa-lg fa-star text-secondary',
            starOn: 'fa fa-lg fa-star text-warning',
            number: 5,
            score: 3,
            click: function(score, evt) {
                console.log
                evt.target.parentElement.parentElement.parentElement.querySelector('#star-score').value = score;
            }
        });
    });
});