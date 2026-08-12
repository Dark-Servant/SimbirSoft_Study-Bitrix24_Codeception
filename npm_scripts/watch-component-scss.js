/**
 * Запуск фоном
 *      nohup npm run watch-component-scss >> scss.log 2>&1 &
 */
const sass = require('sass');
const chokidar = require('chokidar');
const fs = require('fs');

function compile(filePath) {
    if (!filePath.endsWith('.scss')) {
        return;
    }

    const cssFilePath = filePath.replace('.scss', '.css');
    try {
        fs.writeFileSync(cssFilePath, sass.compile(filePath).css);

    } catch(error) {
        console.log((new Date()) + ' ********************** ОШИБКА компиляции SCSS:\n\n', error);
        return;
    }

    console.log((new Date()) + ' Compiled:', cssFilePath);
}

chokidar.watch('components')
        .on('add', (filePath, stats) => compile(filePath))
        .on('change', (filePath, stats) => compile(filePath))
    ;