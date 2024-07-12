$(document).ready(function() {

    let star_raters = $('.star-rating');
    star_raters.each(function(index, star_rater) {
        $(star_rater).raty({
            starType: 'i',
            starOff: 'fa fa-star text-secondary',
            starOn: 'fa fa-star text-warning',
            starWidth: '32px',
            starHeight: '32px',
            number: 5,
            score: 3,
            click: function(score, evt) {
                evt.target.parentElement.parentElement.querySelector('#star-score').value = score;
            }
        });
    });
});