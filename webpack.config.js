const path = require('path');

module.exports = {
  entry: './assets/js/side-cart.js',
  output: {
    filename: 'side-cart.min.js',
    path: path.resolve(__dirname, 'dist'),
  },
};
