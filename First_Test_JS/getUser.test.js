const getUser = require('./getUser');


describe("Test de la function getUser", ()=>{


    // on vérifie qu'on nous return le bon objet pour l'id 1
    it('return le bon objet pour l\id 1', () => {
        expect(getUser(1)).toEqual({ nom: "toto", age: 33, actif: true})
    });

    // on vérifie l'age d'un user précis !
    it('vérifie l\'age ', () => {
        expect(getUser(1).age).toBe(33);
    });

    // on vérifie qu'on return null si aucun id
    it('null si pas d\'id ', () => {
        expect(getUser()).toBeNull();
    });

    // on vérifie qu'on return un user actif pour l'id 1
    it('user is actif for id 1 ', () => {
        expect(getUser(1).actif).toBe(true);
    });

    // on vérifie qu'on return un user inactif pour un autre id que 1
    it('user inactif if !id 1 ', () => {
        expect(getUser(22).actif).toBe(false);
    });

    // on vérifie qu'on return un user dont le nom contient "to"
    it('user name contain "to"', () => {
        expect(getUser(1).nom).toContain('to');
    });

    // on vérifie qu'on return un user majeur pour l'id 1
    it('18 or older ', () => {
        expect(getUser(1).age).toBeGreaterThan(17);
    });
});
