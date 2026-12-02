import fs from 'fs';

const lines = fs.readFileSync('tests/extracted_script5.js', 'utf8').split('\n');

// Find all DOM queries: getElementById, querySelector, etc.
lines.forEach((line, idx) => {
    // Check if property is accessed on result of getElementById without null check
    const m = line.match(/document\.getElementById\(['"]([^'"]+)['"]\)\.([a-zA-Z0-9_]+)/);
    if (m) {
        console.log(`Line ${idx + 1}: Unchecked getElementById('${m[1]}').${m[2]}`);
    }
});
