const fs = require('fs');
const pdf = require('pdf-parse');

let dataBuffer = fs.readFileSync('./P4-SPK-RPL.pdf');

pdf(dataBuffer).then(function(data) {
    fs.writeFileSync('./P4-SPK-RPL.txt', data.text);
}).catch(function(error){
    console.error(error);
});
