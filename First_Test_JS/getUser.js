function getUser(id) {

    if (!id) {
        return null;        
    };
    
    if(id === 1) {

        return { nom: "toto", age: 33, actif: true};
    };

        return { nom: "tata", age: 44, actif: false};
};

module.exports = getUser;