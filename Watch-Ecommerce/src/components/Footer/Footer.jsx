import React from "react";
import footerLogo from "../../assets/logo.png";
import Banner from "../../assets/website/footer-pattern.jpg";
import {
  FaFacebook,
  FaInstagram,
  FaLinkedin,
  FaLocationArrow,
  FaMobileAlt,
} from "react-icons/fa";

const BannerImg = {
  backgroundImage: `url(${Banner})`,
  backgroundPosition: "bottom",
  backgroundRepeat: "no-repeat",
  backgroundSize: "cover",
  height: "100%",
  width: "100%",
};

const FooterLinks = [
  { title: "Home", link: "/#" },
  { title: "Collections", link: "/#collections" },
  { title: "Men Watches", link: "/#men-watches" },
  { title: "Women Watches", link: "/#women-watches" },
  { title: "Smart Watches", link: "/#smart-watches" },
];

const Footer = () => {
  return (
    <div style={BannerImg} className="text-white">
      <div className="container">
        <div data-aos="zoom-in" className="grid pt-5 md:grid-cols-3 pb-44">
          
          {/* Company Details */}
          <div className="px-4 py-8">
            <h1 className="flex items-center gap-3 mb-3 text-xl font-bold text-justify sm:text-3xl sm:text-left">
              <img src={footerLogo} alt="Logo" className="max-w-[50px]" />
              ChronoLux
            </h1>
            <p>
              Explore our premium collection of timepieces — luxury watches crafted for elegance, precision, and style.
            </p>
          </div>

          {/* Footer Links */}
          <div className="grid grid-cols-2 col-span-2 sm:grid-cols-3 md:pl-10">
            
            <div>
              <div className="px-4 py-8">
                <h1 className="mb-3 text-xl font-bold text-justify sm:text-xl sm:text-left">
                  Quick Links
                </h1>
                <ul className="flex flex-col gap-3">
                  {FooterLinks.map((link) => (
                    <li
                      className="text-gray-200 duration-300 cursor-pointer hover:text-[#c9a24d] hover:translate-x-1"
                      key={link.title}
                    >
                      <a href={link.link}>{link.title}</a>
                    </li>
                  ))}
                </ul>
              </div>
            </div>

            <div>
              <div className="px-4 py-8">
                <h1 className="mb-3 text-xl font-bold text-justify sm:text-xl sm:text-left">
                  Explore
                </h1>
                <ul className="flex flex-col gap-3">
                  <li className="text-gray-200 duration-300 cursor-pointer hover:text-[#c9a24d] hover:translate-x-1">
                    New Arrivals
                  </li>
                  <li className="text-gray-200 duration-300 cursor-pointer hover:text-[#c9a24d] hover:translate-x-1">
                    Best Sellers
                  </li>
                  <li className="text-gray-200 duration-300 cursor-pointer hover:text-[#c9a24d] hover:translate-x-1">
                    Limited Edition
                  </li>
                </ul>
              </div>
            </div>

            {/* Social & Contact */}
            <div>
              <div className="flex items-center gap-3 mt-6">
                <a href="#"><FaInstagram className="text-3xl" /></a>
                <a href="#"><FaFacebook className="text-3xl" /></a>
                <a href="#"><FaLinkedin className="text-3xl" /></a>
              </div>
              <div className="mt-6">
                <div className="flex items-center gap-3">
                  <FaLocationArrow />
                  <p>Noida, Uttar Pradesh</p>
                </div>
                <div className="flex items-center gap-3 mt-3">
                  <FaMobileAlt />
                  <p>+91 123456789</p>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  );
};

export default Footer;
