import React from "react";
import Img1 from "../../assets/shirt/shirt.png";
import Img2 from "../../assets/shirt/shirt2.png";
import Img3 from "../../assets/shirt/shirt3.png";
import { FaStar } from "react-icons/fa";

const ProductsData = [
  {
    id: 1,
    img: Img1,
    title: "Heritage Classic",
    description:
      "A timeless design crafted for everyday elegance and long-lasting performance.",
  },
  {
    id: 2,
    img: Img2,
    title: "Modern Precision",
    description:
      "Minimal aesthetics with precision engineering for the modern lifestyle.",
  },
  {
    id: 3,
    img: Img3,
    title: "Signature Series",
    description:
      "Designed for those who value detail, durability, and refined craftsmanship.",
  },
];

const TopProducts = ({ handleOrderPopup }) => {
  return (
    <section className="mt-24 mb-28">
      <div className="container">

        {/* Header */}
        <div className="max-w-[600px] mb-20">
          <p
            data-aos="fade-up"
            className="text-sm tracking-widest uppercase text-[#c9a24d]"
          >
            Customer Favorites
          </p>

          <h1
            data-aos="fade-up"
            className="text-3xl font-semibold tracking-wide"
          >
            Top Rated Watches
          </h1>

          <p
            data-aos="fade-up"
            className="mt-2 text-xs leading-relaxed text-gray-400"
          >
            Our most admired timepieces, trusted for precision and timeless style.
          </p>
        </div>

        {/* Cards */}
        <div className="grid grid-cols-1 gap-20 sm:grid-cols-2 md:grid-cols-3 place-items-center">
          {ProductsData.map((data) => (
            <div
              key={data.id}
              data-aos="zoom-in"
              className="relative group max-w-[300px]
              rounded-2xl
              bg-gradient-to-b from-[#0f172a] to-[#020617]
              border border-gray-700
              shadow-xl
              hover:border-[#c9a24d]/60
              transition"
            >
              {/* Image */}
              <div className="h-[120px] flex justify-center">
                <img
                  src={data.img}
                  alt=""
                  className="max-w-[150px]
                  -translate-y-16
                  group-hover:scale-105
                  transition
                  drop-shadow-[0_15px_25px_rgba(0,0,0,0.6)]"
                />
              </div>

              {/* Content */}
              <div className="px-5 pb-6 space-y-3 text-center">
                {/* Rating */}
                <div className="flex justify-center gap-1">
                  <FaStar className="text-[#c9a24d]" />
                  <FaStar className="text-[#c9a24d]" />
                  <FaStar className="text-[#c9a24d]" />
                  <FaStar className="text-[#c9a24d]" />
                </div>

                <h2 className="text-lg font-medium tracking-wide">
                  {data.title}
                </h2>

                <p className="text-xs text-gray-400 line-clamp-2">
                  {data.description}
                </p>

                <button
                  onClick={handleOrderPopup}
                  className="px-6 py-1.5 mt-2 text-sm
                  rounded-full
                  bg-[#c9a24d] text-black
                  hover:bg-yellow-500 hover:scale-105
                  transition"
                >
                  Order Now
                </button>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};

export default TopProducts;
