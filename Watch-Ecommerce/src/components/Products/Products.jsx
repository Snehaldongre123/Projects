import React from "react";
import Img1 from "../../assets/women/women.png";
import Img2 from "../../assets/women/women2.jpg";
import Img3 from "../../assets/women/women3.jpg";
import Img4 from "../../assets/women/women4.jpg";
import { FaStar } from "react-icons/fa6";

const ProductsData = [
  {
    id: 1,
    img: Img1,
    title: "Classic Timepiece",
    rating: 5.0,
    detail: "Stainless Finish",
    aosDelay: "0",
  },
  {
    id: 2,
    img: Img2,
    title: "Heritage Watch",
    rating: 4.5,
    detail: "Leather Strap",
    aosDelay: "200",
  },
  {
    id: 3,
    img: Img3,
    title: "Midnight Series",
    rating: 4.7,
    detail: "Automatic Movement",
    aosDelay: "400",
  },
  {
    id: 4,
    img: Img4,
    title: "Royal Edition",
    rating: 4.4,
    detail: "Sapphire Glass",
    aosDelay: "600",
  },
  {
    id: 5,
    img: Img2,
    title: "Velocity Pro",
    rating: 4.5,
    detail: "Chronograph",
    aosDelay: "800",
  },
];

const Products = () => {
  return (
    <section className="mt-20 mb-16">
      <div className="container">

        {/* Header */}
        <div className="max-w-[650px] mx-auto mb-14 text-center">
          <p
            data-aos="fade-up"
            className="mb-2 text-sm tracking-widest uppercase text-[#c9a24d]"
          >
            Crafted With Precision
          </p>

          <h1
            data-aos="fade-up"
            className="text-3xl font-semibold tracking-wide"
          >
            Premium Watch Collection
          </h1>

          <p
            data-aos="fade-up"
            className="mt-3 text-xs leading-relaxed text-gray-400"
          >
            Discover timeless designs built for elegance, accuracy,
            and everyday performance.
          </p>
        </div>

        {/* Products Grid */}
        <div className="grid grid-cols-1 gap-8 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 place-items-center">
          {ProductsData.map((data) => (
            <div
              key={data.id}
              data-aos="fade-up"
              data-aos-delay={data.aosDelay}
              className="cursor-pointer group"
            >
              {/* Image Card */}
              <div
                className="flex items-center justify-center
                w-[180px] h-[240px]
                rounded-xl
                bg-gradient-to-b from-[#0f172a] to-[#020617]
                border border-gray-700
                overflow-hidden
                group-hover:border-[#c9a24d]/50
                transition"
              >
                <img
                  src={data.img}
                  alt=""
                  className="object-contain max-w-full max-h-full"
                />
              </div>

              {/* Text */}
              <div className="mt-4 space-y-1 text-center">
                <h3 className="text-sm font-medium tracking-wide">
                  {data.title}
                </h3>

                <p className="text-xs text-gray-400">
                  {data.detail}
                </p>

                <div className="flex items-center justify-center gap-1">
                  <FaStar className="text-[#c9a24d]" />
                  <span className="text-xs">{data.rating}</span>
                </div>
              </div>
            </div>
          ))}
        </div>

        {/* CTA */}
        <div className="flex justify-center mt-14">
          <button
            className="px-8 py-2 text-sm tracking-wide rounded-full
            bg-[#c9a24d] text-black
            hover:bg-yellow-500 hover:scale-105 transition"
          >
            View Full Collection
          </button>
        </div>
      </div>
    </section>
  );
};

export default Products;
