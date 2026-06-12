const getDiscount = require('./getDiscount');

describe("getDiscount", ()=>{

    it('vérifie le promo10', ()=>{
        expect(getDiscount(10, "codepromo10")).toBe(9);
    });

    it('vérifie le promo20', ()=>{
        expect(getDiscount(10, "codepromo20")).toBe(8);
    });

    it('vérifie si mauvais code = erreur', ()=>{
        expect(()=>{getDiscount(10, "toto")}).toThrow("Code Promo invalide");
    });

});