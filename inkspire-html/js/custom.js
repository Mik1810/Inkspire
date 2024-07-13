// to get current year
function getYear() {
    var currentDate = new Date();
    var currentYear = currentDate.getFullYear();
    document.querySelector("#displayYear").innerHTML = currentYear;
}

getYear();

// owl carousel 
$('.owl-carousel').owlCarousel({
    loop: true,
    margin: 10,
    nav: true,
    autoplay: true,
    autoplayHoverPause: true,
    responsive: {
        0: {
            items: 1
        },
        600: {
            items: 3
        },
        1000: {
            items: 6
        }
    }
})

$(document).ready(function() {
    $('#carouselExampleIndicators').on('slide.bs.carousel', function (e) {
      var slide = $(e.relatedTarget);
      var colore = slide.data('colore');
      $('.slider_container').css('background-color', colore);
    });
  });
  