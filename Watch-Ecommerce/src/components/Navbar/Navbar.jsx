import React from "react";
import Logo from "../../assets/logo.png";
import { IoMdSearch } from "react-icons/io";
import { FaCartShopping } from "react-icons/fa6";
import { FaCaretDown } from "react-icons/fa";

const Menu = [
  { id: 1, name: "Home", link: "/#" },
  { id: 2, name: "Collections", link: "/#" },
  { id: 3, name: "Men Watches", link: "/#" },
  { id: 4, name: "Women Watches", link: "/#" },
  { id: 5, name: "Smart Watches", link: "/#" },
];

const DropdownLinks = [
  { id: 1, name: "New Arrivals", link: "/#" },
  { id: 2, name: "Best Sellers", link: "/#" },
  { id: 3, name: "Limited Edition", link: "/#" },
];

const Navbar = ({ handleOrderPopup }) => {
  return (
    <div className="relative z-40 bg-[#0f172a] text-gray-100 shadow-lg">
      
      {/* Upper Navbar */}
      <div className="py-3 border-b border-gray-700">
        <div className="container flex items-center justify-between">

          {/* Logo */}
          <a href="#" className="flex items-center gap-2 text-2xl font-bold">
            <img src={Logo} alt="Logo" className="w-10" />
            <span className="tracking-wide text-[#c9a24d]">
              ChronoLux
            </span>
          </a>

          {/* Right Section */}
          <div className="flex items-center gap-5">

            {/* Search */}
            <div className="relative hidden sm:block group">
              <input
                type="text"
                placeholder="Search watches"
                className="w-[220px] group-hover:w-[320px] transition-all duration-300
                rounded-full px-4 py-1 text-sm bg-[#111827]
                border border-gray-600 focus:outline-none
                focus:border-[#c9a24d]"
              />
              <IoMdSearch className="absolute top-1/2 right-4 -translate-y-1/2 text-gray-400 group-hover:text-[#c9a24d]" />
            </div>

            {/* Cart / Order */}
            <button
              onClick={() => handleOrderPopup()}
              className="flex items-center gap-2 px-4 py-1 rounded-full
              bg-[#c9a24d] text-black font-medium
              hover:bg-yellow-500 transition"
            >
              <span className="hidden sm:block">Cart</span>
              <FaCartShopping className="text-lg" />
            </button>

            
          </div>
        </div>
      </div>

      {/* Lower Navbar */}
      <div data-aos="zoom-in" className="flex justify-center">
        <ul className="items-center hidden gap-6 py-3 text-sm sm:flex">

          {Menu.map((data) => (
            <li key={data.id}>
              <a
                href={data.link}
                className="px-3 py-2 transition hover:text-[#c9a24d]"
              >
                {data.name}
              </a>
            </li>
          ))}

          {/* Dropdown */}
          <li className="relative cursor-pointer group">
            <div className="flex items-center gap-1 px-3 py-2">
              Explore
              <FaCaretDown className="transition group-hover:rotate-180" />
            </div>

            <div className="absolute top-full mt-2 hidden w-[220px]
              rounded-xl bg-[#111827] border border-gray-700
              group-hover:block shadow-xl"
            >
              <ul>
                {DropdownLinks.map((data) => (
                  <li key={data.id}>
                    <a
                      href={data.link}
                      className="block px-4 py-2 rounded-lg
                      hover:bg-[#0f172a] hover:text-[#c9a24d] transition"
                    >
                      {data.name}
                    </a>
                  </li>
                ))}
              </ul>
            </div>
          </li>

        </ul>
      </div>
    </div>
  );
};

export default Navbar;
