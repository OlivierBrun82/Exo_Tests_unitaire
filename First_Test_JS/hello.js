// faire une function qui reçoit un nom ou bonsoir nom selon l'heure

function hello(name) {

    // on get l'heure actuelle
    const heure = new Date().getHours();
    const salutation = heure < 18 ? 'bonjour' : 'bonsoir';
   
        return `${salutation} ${name} !`;

};

// var a = new Date
// console.log(a);

// console.log(hello('toto'));

module.exports = hello;

