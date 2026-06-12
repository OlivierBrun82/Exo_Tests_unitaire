const multiply = require('./multiply');

    describe("tests de la function multiply", ()=> {
        // produit d'entier
        it("test d'une multiplaction de de chiffre entier", ()=> {
                    expect(multiply(5,5)).toBe(25);
        });
        // produit avec un zero
        it("test d'une multiplaction de de chiffre entier", ()=> {
                    expect(multiply(0,5)).toBe(0);
        });
        // produit de deux nbr négatif
        it("test d'une multiplaction de de chiffre entier", ()=> {
                    expect(multiply(-5,-5)).toBe(25);
        });
        // produit d'un négatif et d'un entier
        it("test d'une multiplaction de de chiffre entier", ()=> {
                    expect(multiply(-5,5)).toBe(-25);
        });
    });