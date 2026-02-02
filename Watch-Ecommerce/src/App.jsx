import React from "react";
import Navbar from "./components/Navbar/Navbar";
import Hero from "./components/Hero/Hero";
import Products from "./components/Products/Products";
import AOS from "aos";
import "aos/dist/aos.css";
import TopProducts from "./components/TopProducts/TopProducts";
import Banner from "./components/Banner/Banner";
import Subscribe from "./components/Subscribe/Subscribe";
import Testimonials from "./components/Testimonials/Testimonials";
import Footer from "./components/Footer/Footer";
import Popup from "./components/Popup/Popup";

const App = () => {
  const [orderPopup, setOrderPopup] = React.useState(false);

  // Fixed luxury popup open/close
  const handleOrderPopup = () => {
    setOrderPopup(!orderPopup);
  };

  React.useEffect(() => {
    AOS.init({
      offset: 100,
      duration: 800,
      easing: "ease-in-sine",
      delay: 100,
    });
    AOS.refresh();
  }, []);

  return (
    <div className="duration-200 bg-[#020617] text-white">
      <Navbar handleOrderPopup={handleOrderPopup} />
      <Hero handleOrderPopup={handleOrderPopup} />
      <Products />
      <TopProducts handleOrderPopup={handleOrderPopup} />
      <Banner />
      <Subscribe />
      <Testimonials />
      <Footer />

      {/* Luxury Fixed Order Popup */}
      {orderPopup && (
        <div className="fixed inset-0 z-50 flex items-center justify-center transition duration-300 bg-black/60 backdrop-blur-sm">
          <div className="relative w-[350px] p-6 rounded-2xl bg-[#111827] shadow-2xl border border-gray-700">
            <div className="flex items-center justify-between mb-4">
              <h2 className="text-xl font-semibold text-[#c9a24d]">
                Place Your Order
              </h2>
              <button
                className="text-white text-2xl hover:text-[#c9a24d] transition"
                onClick={handleOrderPopup}
              >
                &times;
              </button>
            </div>

            {/* Form */}
            <form
              onSubmit={(e) => {
                e.preventDefault();
                handleOrderPopup(); // close popup after submit
              }}
              className="flex flex-col gap-4"
            >
              <input
                type="text"
                placeholder="Name"
                className="w-full px-4 py-2 rounded-full bg-[#020617] border border-gray-600 text-white outline-none focus:border-[#c9a24d]"
                required
              />
              <input
                type="email"
                placeholder="Email"
                className="w-full px-4 py-2 rounded-full bg-[#020617] border border-gray-600 text-white outline-none focus:border-[#c9a24d]"
                required
              />
              <input
                type="text"
                placeholder="Address"
                className="w-full px-4 py-2 rounded-full bg-[#020617] border border-gray-600 text-white outline-none focus:border-[#c9a24d]"
                required
              />

              <button
                type="submit"
                className="w-full px-4 py-2 mt-2 font-medium rounded-full bg-[#c9a24d] text-black hover:bg-yellow-500 transition duration-200"
              >
                Submit Order
              </button>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

export default App;
