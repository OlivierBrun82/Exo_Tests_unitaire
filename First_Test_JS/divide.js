function divide(a,b) {
    if (b === 0) {
        throw new Error("division par 0 impossible");
    }

    return a / b;
}
module.exports = divide;