// function pour un panier d'achat
function calculateShipping(basketPrice) {
    const day = new Date().getDay();

    //si le montant est négatif on leve une erreur
    if (basketPrice <0) {
        throw new Error("panier invalide");
    };
    //si le panier depasse 50euros livraison gratuite
    if (basketPrice >50) {
        return 0;
    };
    //si on est le samedi ou le dimanche livraison gratuite
    if (day === 0 || day === 6 ) {
        return 0;
    };
        return 5;
};

// var a = new Date().getDay();
// console.log(a);

// const day = new Date().getDay();
// var b = (day === 6) || (day === 0);
// console.log(b);


module.exports = calculateShipping;