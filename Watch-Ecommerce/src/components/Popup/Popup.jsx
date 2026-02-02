import React from "react";
import { IoCloseOutline } from "react-icons/io5";

const Popup = ({ orderPopup, setOrderPopup }) => {
  return (
    <>
      {orderPopup && (
        <div className="fixed inset-0 z-50 flex items-center justify-center">
          
          {/* Overlay */}
          <div
            className="absolute inset-0 bg-black/60 backdrop-blur-sm"
            onClick={() => setOrderPopup(false)}
          />

          {/* Modal */}
          <div className="relative z-10 w-[320px] rounded-2xl
            bg-gradient-to-b from-[#0f172a] to-[#0b1220]
            border border-gray-700 shadow-2xl p-6 text-gray-100"
          >
            
            {/* Header */}
            <div className="flex items-center justify-between mb-4">
              <h1 className="text-lg font-semibold tracking-wide">
                Reserve Your Timepiece
              </h1>
              <IoCloseOutline
                className="text-2xl cursor-pointer text-gray-400 hover:text-[#c9a24d] transition"
                onClick={() => setOrderPopup(false)}
              />
            </div>

            {/* Subtitle */}
            <p className="mb-5 text-xs text-gray-400">
              Complete the form below and our team will contact you shortly to
              confirm your order.
            </p>

            {/* Form */}
            <div className="space-y-3">
              <input
                type="text"
                placeholder="Full Name"
                className="w-full px-4 py-2 text-sm rounded-full
                bg-[#111827] border border-gray-600
                focus:outline-none focus:border-[#c9a24d]"
              />

              <input
                type="email"
                placeholder="Email Address"
                className="w-full px-4 py-2 text-sm rounded-full
                bg-[#111827] border border-gray-600
                focus:outline-none focus:border-[#c9a24d]"
              />

              <input
                type="text"
                placeholder="Shipping Address"
                className="w-full px-4 py-2 text-sm rounded-full
                bg-[#111827] border border-gray-600
                focus:outline-none focus:border-[#c9a24d]"
              />
            </div>

            {/* CTA */}
            <div className="flex justify-center mt-6">
              <button
                className="px-6 py-2 text-sm font-medium rounded-full
                bg-[#c9a24d] text-black
                hover:bg-yellow-500 hover:scale-105 transition"
              >
                Confirm Reservation
              </button>
            </div>

            {/* Footer note */}
            <p className="mt-4 text-[11px] text-center text-gray-500">
              100% Authentic · Secure Payment · Insured Delivery
            </p>
          </div>
        </div>
      )}
    </>
  );
};

export default Popup;
