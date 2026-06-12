const divide = require('./divide');

describe('Test de la function divide', ()=>{

    it("résultat d'une division normal", ()=>{
        expect(divide(9,3)).toBe(3);
    });

    // function flêché pour attraper le catch
    it("met une erreur si division par 0", ()=>{
        expect(()=>{divide(10, 0)}).toThrow('division par 0 impossible');
    });

});