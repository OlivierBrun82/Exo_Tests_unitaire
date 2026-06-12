const isAdult = require('./isAdult');

describe("Test de la function isAdult", ()=> {

    // est sup a 18ans
    it("À plus de 18ans", ()=> {
        expect(isAdult(19)).toBe(true);
    });

    // est exacte à 18 ans
    it("exact 18ans", ()=> {
        expect(isAdult(18)).toBe(true);
    });

    // return false si inférieur à 18ans
    it("À moins de 18ans", ()=> {
        expect(isAdult(14)).toBe(false);
    });
});