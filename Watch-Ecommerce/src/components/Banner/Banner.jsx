import React from "react";
import BannerImg from "../../assets/women/women2.jpg";
import { GrSecure } from "react-icons/gr";
import { IoFastFood } from "react-icons/io5";
import { GiFoodTruck } from "react-icons/gi";

const Banner = () => {
  return (
    <section className="relative min-h-[550px] flex items-center py-16 bg-gradient-to-b from-[#0b1220] to-[#0f172a]">
      <div className="container">
        <div className="grid items-center grid-cols-1 gap-12 sm:grid-cols-2">

          {/* Image Section */}
          <div data-aos="zoom-in" className="relative flex justify-center">
            <div className="absolute inset-0 rounded-full blur-3xl bg-[#c9a24d]/10" />
            <img
              src={BannerImg}
              alt="Luxury Watch Collection"
              className="relative z-10 max-w-[420px] h-[360px] w-full
              object-cover rounded-3xl
              shadow-[0_25px_50px_rgba(0,0,0,0.7)]
              border border-gray-700"
            />
          </div>

          {/* Text Section */}
          <div className="flex flex-col justify-center gap-6">

            <h1
              data-aos="fade-up"
              className="text-3xl font-semibold leading-tight text-gray-100 sm:text-4xl"
            >
              Where Time Meets Perfection
              <span className="block mt-1 font-bold text-[#c9a24d]">
                Winter Watch Collection · Up to 50% Off
              </span>
            </h1>

            <p
              data-aos="fade-up"
              className="max-w-md text-sm leading-6 text-gray-400"
            >
              Discover precision-engineered timepieces crafted for elegance,
              durability, and performance. Every watch reflects timeless
              craftsmanship and modern innovation — designed for those who
              value every second.
            </p>

            {/* Features */}
            <div className="grid gap-4 mt-4 sm:grid-cols-2">

              <div
                data-aos="fade-up"
                className="flex items-center gap-4 p-4 rounded-2xl
                bg-[#111827]/80 backdrop-blur
                border border-gray-700 hover:border-[#c9a24d]/60 transition"
              >
                <GrSecure className="w-12 h-12 p-3 text-[#c9a24d] bg-[#0f172a] rounded-full" />
                <p className="text-sm text-gray-200">
                  Swiss-Grade Craftsmanship
                </p>
              </div>

              <div
                data-aos="fade-up"
                className="flex items-center gap-4 p-4 rounded-2xl
                bg-[#111827]/80 backdrop-blur
                border border-gray-700 hover:border-[#c9a24d]/60 transition"
              >
                <IoFastFood className="w-12 h-12 p-3 text-[#c9a24d] bg-[#0f172a] rounded-full" />
                <p className="text-sm text-gray-200">
                  Fast, Secure & Insured Delivery
                </p>
              </div>

              <div
                data-aos="fade-up"
                className="flex items-center gap-4 p-4 rounded-2xl
                bg-[#111827]/80 backdrop-blur
                border border-gray-700 hover:border-[#c9a24d]/60 transition"
              >
                <GiFoodTruck className="w-12 h-12 p-3 text-[#c9a24d] bg-[#0f172a] rounded-full" />
                <p className="text-sm text-gray-200">
                  Trusted & Secure Payments
                </p>
              </div>

              <div
                data-aos="fade-up"
                className="flex items-center gap-4 p-4 rounded-2xl
                bg-[#111827]/80 backdrop-blur
                border border-gray-700 hover:border-[#c9a24d]/60 transition"
              >
                <GiFoodTruck className="w-12 h-12 p-3 text-[#c9a24d] bg-[#0f172a] rounded-full" />
                <p className="text-sm text-gray-200">
                  Limited-Edition Seasonal Offers
                </p>
              </div>

            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default Banner;
