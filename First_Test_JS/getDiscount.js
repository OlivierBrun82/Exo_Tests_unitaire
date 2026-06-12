// une function 'getDiscount' qui attend un int 'price' et une string 'code'
function getDiscount(price, code) {

  if (code === 'codepromo10') {

    return price * 0.9;

  };
  if (code === 'codepromo20') {

    return price * 0.8;
    };
    
    throw new Error("Code Promo invalide");


};

module.exports = getDiscount;