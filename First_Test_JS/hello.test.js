const hello = require('./hello');

// un autre prénom

describe("hello", ()=>{

    // tester return bonjour à 10h (cas nominal)
    it("Bonjour à 10h", ()=>{
        jest.spyOn(global, 'Date').mockImplementation(()=>({
            getHours: () => 8
        }));

        const result = hello('toto');

        expect(result).toBe('bonjour toto !');

        jest.restoreAllMocks();

    });

    // tester return bonsoir à 20h
    it("Bonsoir à 20h", ()=>{
        jest.spyOn(global, 'Date').mockImplementation(()=>({
            getHours: () => 20
        }));

        const result = hello('tata');

        expect(result).toBe('bonsoir tata !');

        jest.restoreAllMocks();

    });

    // tester return bonjour à 17h (cas limite)
    it("Bojour à 17h", ()=>{
        
    })
    // tester return bonsoir à 18h
   
    // Bonsoir à minuit

    // un autre prénom
   
});