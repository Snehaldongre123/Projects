import React from "react";
import Banner from "../../assets/website/orange-pattern.jpg";

const BannerImg = {
  backgroundImage: `url(${Banner})`,
  backgroundPosition: "center",
  backgroundRepeat: "no-repeat",
  backgroundSize: "cover",
  height: "100%",
  width: "100%",
};

const Subscribe = () => {
  return (
    <div
      data-aos="zoom-in"
      className="mb-20 text-white bg-gray-100 dark:bg-gray-800"
      style={BannerImg}
    >
      <div className="container py-14 backdrop-blur-sm">
        <div className="max-w-xl mx-auto space-y-6 text-center sm:text-left">
          
          <h1 className="text-2xl font-semibold sm:text-4xl">
            Get Notified About New Arrivals
          </h1>

          <p className="text-sm text-gray-200">
            Subscribe to receive updates on exclusive watches and limited editions.
          </p>

          {/* Input + Button */}
          <div className="flex flex-col gap-4 sm:flex-row">
            <input
              data-aos="fade-up"
              type="email"
              placeholder="Enter your email"
              className="w-full px-4 py-3 text-black rounded-md outline-none"
            />

            <button
              data-aos="fade-up"
              className="px-6 py-3 font-medium rounded-md
              bg-[#c9a24d] text-black
              hover:bg-yellow-500 hover:scale-105
              transition"
            >
              Subscribe
            </button>
          </div>

        </div>
      </div>
    </div>
  );
};

export default Subscribe;
