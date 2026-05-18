import daisyui from 'daisyui'

const pnschool = require('./resources/themes/pnschool')
const pnschooldark = require('./resources/themes/pnschooldark')
const rosevoid = require('./resources/themes/rosevoid')
const nebula = require('./resources/themes/nebula')
const midnight = require('./resources/themes/midnight')
const crimsonvoid = require('./resources/themes/crimsonvoid')
const obsidian = require('./resources/themes/obsidian')
const aurora = require('./resources/themes/aurora')
const arctic = require('./resources/themes/arctic')

/** @type {import('tailwindcss').Config} */
export default {

    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./app/Livewire/**/*.php",
    ],

    theme: {
        extend: {},
    },

    plugins: [daisyui],

    daisyui: {

        themes: [
            pnschool,
            pnschooldark,
            rosevoid,
            nebula,
            midnight,
            crimsonvoid,
            obsidian,
            aurora,
            arctic
        ]
    }
}
