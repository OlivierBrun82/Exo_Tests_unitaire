const add = require('./add');

// défini un test préci
// it(); || test();
// contient deux arguments
// 1- Une phrase de description de ce que l'on va tester
// 2- Les fonctions qui contient le test

describe("add function", ()=>{
    
    it("retourne bien la somme de deux nombre", ()=>{
        const a = 52;
        const b = 48;

        const result = add(a, b);

        expect(result).toBe(100);
    });

    it("retourne la somme de deux nombre négatif", ()=>{
        const a = -52;
        const b = -48;

        const result = add(a, b);

        expect(result).toBe(-100);
    });

    it("un positif et un négatif", ()=>{
        expect(add(10, -5)).toBe(5);
    });

    it("un positif et un zero", ()=>{
        expect(add(0,5)).toBe(5);
    });

});
//describe (l'utiliser)
// tester deux autres choses sur la fonction add