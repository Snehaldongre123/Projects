import React from "react";
import Image1 from "../../assets/hero/women.png";
import Image2 from "../../assets/hero/shopping.png";
import Image3 from "../../assets/hero/sale.png";
import Slider from "react-slick";

const ImageList = [
  {
    id: 1,
    img: Image1,
    title: "Precision That Defines Time",
    description:
      "Experience luxury timepieces crafted with precision engineering, refined materials, and timeless design — built for those who value every second.",
  },
  {
    id: 2,
    img: Image2,
    title: "Designed for Every Moment",
    description:
      "From everyday elegance to bold statements, our watch collections blend innovation and craftsmanship for modern lifestyles.",
  },
  {
    id: 3,
    img: Image3,
    title: "Limited Edition Collection",
    description:
      "Exclusive designs, premium finishes, and unmatched accuracy — discover watches created for those who demand distinction.",
  },
];

const Hero = ({ handleOrderPopup }) => {
  const settings = {
    dots: true,
    arrows: false,
    infinite: true,
    speed: 900,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 4500,
    cssEase: "ease-in-out",
    pauseOnHover: false,
    pauseOnFocus: true,
  };

  return (
    <section className="relative overflow-hidden min-h-[600px] sm:min-h-[700px]
      bg-gradient-to-br from-[#0b1220] via-[#0f172a] to-black
      flex items-center text-gray-100"
    >
      {/* Decorative Glow */}
      <div className="absolute top-[-40%] right-[-10%] w-[600px] h-[600px]
        bg-[#c9a24d]/10 rounded-full blur-3xl"
      />

      <div className="container relative z-10 pb-10 sm:pb-0">
        <Slider {...settings}>
          {ImageList.map((data) => (
            <div key={data.id}>
              <div className="grid items-center grid-cols-1 sm:grid-cols-2">

                {/* Text Section */}
                <div className="flex flex-col justify-center order-2 gap-5 pt-10 text-center sm:order-1 sm:pt-0 sm:text-left"
                >
                  <h1
                    data-aos="zoom-out"
                    data-aos-duration="600"
                    data-aos-once="true"
                    className="text-4xl font-semibold leading-tight sm:text-5xl lg:text-6xl"
                  >
                    {data.title}
                  </h1>

                  <p
                    data-aos="fade-up"
                    data-aos-duration="600"
                    data-aos-delay="100"
                    className="max-w-md mx-auto text-sm text-gray-400 sm:text-base sm:mx-0"
                  >
                    {data.description}
                  </p>

                  <div
                    data-aos="fade-up"
                    data-aos-duration="600"
                    data-aos-delay="300"
                  >
                    <button
                      onClick={handleOrderPopup}
                      className="px-6 py-2 rounded-full
                      bg-[#c9a24d] text-black font-medium
                      hover:bg-yellow-500 hover:scale-105 transition"
                    >
                      Explore Collection
                    </button>
                  </div>
                </div>

                {/* Image Section */}
                <div className="order-1 sm:order-2">
                  <div
                    data-aos="zoom-in"
                    data-aos-once="true"
                    className="relative"
                  >
                    <img
                      src={data.img}
                      alt="Luxury Watch"
                      className="w-[280px] h-[280px]
                        sm:w-[420px] sm:h-[420px]
                        object-contain mx-auto drop-shadow-2xl"
                    />
                  </div>
                </div>

              </div>
            </div>
          ))}
        </Slider>
      </div>
    </section>
  );
};

export default Hero;
