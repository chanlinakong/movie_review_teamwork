<div id="carouselExampleIndicators" class="carousel slide carousel-fade position-relative" data-bs-ride="carousel" data-bs-wrap="true" data-bs-interval="4500" data-bs-pause="false">
    <div class="container px-1 position-relative">
        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <!-- Slides -->
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?php echo $bashUrl . '/assets/carousel_images/ci1.jpg'; ?>" class="d-block w-100" alt="First slide" style="height: 550px;">
            </div>
            <div class="carousel-item">
                <img src="<?php echo $bashUrl . '/assets/carousel_images/ci2.jpg'; ?>" class="d-block w-100" alt="Second slide" style="height: 550px;">
            </div>
            <div class="carousel-item">
                <img src="<?php echo $bashUrl . '/assets/carousel_images/ci3.jpg'; ?>" class="d-block w-100" alt="Third slide" style="height: 550px;">
            </div>
        </div>
        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
