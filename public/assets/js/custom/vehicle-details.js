 $(document).ready(function() {
      
        
        const $mainImage = $('#main-vehicle-image');
        
        // Store its original src and alt attributes when the page loads
        const originalImageSrc = $mainImage.attr('src');
        const originalImageAlt = $mainImage.attr('alt');
        
        // --- Thumbnail Click Logic ---
        $('.thumbnail-image').on('click', function() {
            const $this = $(this); // Cache the clicked thumbnail

            // Get the src and alt from the clicked thumbnail
            const newImageSrc = $this.attr('src');
            const newImageAlt = $this.attr('alt');

            // Update the main image
            $mainImage.attr('src', newImageSrc).attr('alt', newImageAlt);

            // Update the active state
            $('.thumbnail-image').removeClass('active-thumbnail');
            $this.addClass('active-thumbnail');
        });

        // --- NEW: Main Image Click Logic (to reset) ---
        $mainImage.on('click', function() {
            // Restore the original src and alt attributes
            $(this).attr('src', originalImageSrc).attr('alt', originalImageAlt);

            // Remove the active highlight from all thumbnails
            $('.thumbnail-image').removeClass('active-thumbnail');
        });




         $('.review-slider').slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3000,
                dots: true,
               
               
                responsive: [
                    {
                        breakpoint: 1280,
                        settings: {
                            slidesToShow: 3,
                        }
                    },
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 2,
                        }
                    },
                    {
                        breakpoint: 640,
                        settings: {
                            slidesToShow: 1,
                        }
                    }
                ]
            });

       
    });