const fs = require('fs');
const path = require('path');

const walkSync = (dir, filelist = []) => {
  fs.readdirSync(dir).forEach(file => {
    const dirFile = path.join(dir, file);
    if (fs.statSync(dirFile).isDirectory()) {
      filelist = walkSync(dirFile, filelist);
    } else {
      if (dirFile.endsWith('.blade.php')) {
        filelist.push(dirFile);
      }
    }
  });
  return filelist;
};

const bladeFiles = walkSync(path.join(__dirname, 'resources', 'views'));
let updatedCount = 0;

bladeFiles.forEach(file => {
  let content = fs.readFileSync(file, 'utf8');
  if (content.includes('@forelse')) {
    // We use a regex that matches the entire @forelse block
    // @forelse([expr] as [var]) <body> @empty <empty_body> @endforelse
    let oldContent = content;
    
    // Process nested loops by running the replace multiple times until no @forelse is left
    while(content.includes('@forelse')) {
        content = content.replace(/@forelse\s*\(\s*(.*?)\s+as\s+(.*?)\)([\s\S]*?)@empty([\s\S]*?)@endforelse/g, (match, collection, vars, body, emptyBody) => {
            // Because collection can be complex like "$cables ?? []", we use a generic empty check
            return `@php $__empty_condition = empty(${collection}); @endphp\n@if(!$__empty_condition)\n    @foreach(${collection} as ${vars})${body}    @endforeach\n@else${emptyBody}@endif`;
        });
    }

    if (content !== oldContent) {
      fs.writeFileSync(file, content, 'utf8');
      updatedCount++;
    }
  }
});

console.log(`Fixed @forelse syntax in ${updatedCount} Blade files.`);
