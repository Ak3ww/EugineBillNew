const fs = require('fs');
const path = require('path');

const viewsDir = 'f:/BillingISP/gembok-lara/resources/views/admin';

function replaceInFile(filePath) {
    if (!fs.existsSync(filePath)) return;
    let content = fs.readFileSync(filePath, 'utf8');
    
    // Replace custom "eugine" theme with clean bootstrap-like tailwind colors
    content = content.replace(/eugine-navy/g, 'blue-600');
    content = content.replace(/eugine-onyx/g, 'gray-800');
    content = content.replace(/eugine-alabaster/g, 'gray-50');
    content = content.replace(/eugine-azure/g, 'blue-500');

    // Replace Dashboard Download Report button with btn-primary class to match gembok-bill
    content = content.replace(
        /px-4 py-2 bg-blue-600 text-white rounded-xl text-sm font-bold shadow-lg shadow-blue-600\/20 hover:bg-gray-800 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300/g,
        'btn-primary shadow-sm text-sm'
    );
    
    // Replace View All buttons
    content = content.replace(
        /text-xs font-bold text-blue-500 hover:text-blue-600 transition-colors/g,
        'text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors'
    );

    fs.writeFileSync(filePath, content, 'utf8');
    console.log('Processed', filePath);
}

function walkDir(dir) {
    fs.readdirSync(dir).forEach(file => {
        let fullPath = path.join(dir, file);
        if (fs.statSync(fullPath).isDirectory()) {
            walkDir(fullPath);
        } else if (fullPath.endsWith('.blade.php')) {
            replaceInFile(fullPath);
        }
    });
}

walkDir(viewsDir);
console.log('All files processed.');
