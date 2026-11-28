import re

def verify_blade(filepath):
    # Regex for directives
    # We want to match @name... but be careful about boundaries
    directive_pattern = re.compile(r'@(if|elseif|else|endif|foreach|endforeach|forelse|empty|endforelse|for|endfor|while|endwhile|switch|case|default|endswitch|unless|endunless|isset|endisset|auth|endauth|guest|endguest|can|endcan|error|enderror|push|endpush|section|endsection|show|stop)\b')
    
    stack = []
    
    try:
        with open(filepath, 'r', encoding='utf-8') as f:
            lines = f.readlines()
    except Exception as e:
        print(f"Error reading file: {e}")
        return

    for i, line in enumerate(lines):
        # Naive approach: Strip content inside {{-- --}}?
        # But multiline comments exist.
        # Let's hope no commented-out directives.
        
        matches = directive_pattern.finditer(line)
        for match in matches:
            token = match.group(1)
            line_num = i + 1
            full_match = match.group(0)
            
            # Check for @empty(...) vs @empty
            if token == 'empty':
                # Check if followed by parens
                # Find the position in line
                end_pos = match.end()
                remainder = line[end_pos:].strip()
                if remainder.startswith('('):
                    # It's an @empty(...) block start
                    token = 'empty_check' # Use pseudo token
                else:
                    # It's @empty for forelse
                    pass
            
            # print(f"Line {line_num}: @{token}")
            
            if token in ['if', 'unless', 'isset', 'auth', 'guest', 'can', 'error', 'push', 'section', 'switch', 'foreach', 'forelse', 'for', 'while', 'empty_check']:
                stack.append({'token': token, 'line': line_num})
                
            elif token in ['endif', 'endunless', 'endisset', 'endauth', 'endguest', 'endcan', 'enderror', 'endpush', 'endsection', 'endswitch', 'endforeach', 'endforelse', 'endfor', 'endwhile', 'show', 'stop', 'endempty']:
                
                # Mapping
                expected = []
                if token == 'endif': expected = ['if']
                elif token == 'endforeach': expected = ['foreach']
                elif token == 'endforelse': expected = ['forelse']
                elif token == 'endunless': expected = ['unless']
                elif token == 'endisset': expected = ['isset']
                elif token == 'endauth': expected = ['auth']
                elif token == 'endguest': expected = ['guest']
                elif token == 'endcan': expected = ['can']
                elif token == 'enderror': expected = ['error']
                elif token == 'endpush': expected = ['push']
                elif token == 'endsection': expected = ['section']
                elif token == 'endswitch': expected = ['switch']
                elif token == 'endfor': expected = ['for']
                elif token == 'endwhile': expected = ['while']
                elif token == 'endempty': expected = ['empty_check']
                elif token == 'stop': expected = ['section']
                elif token == 'show': expected = ['section']
                
                if not stack:
                    print(f"ERROR at Line {line_num}: Unexpected @{token}. Stack empty.")
                    return
                
                top = stack[-1]
                if top['token'] not in expected:
                    print(f"ERROR at Line {line_num}: Unexpected @{token}. Expected closing for @{top['token']} (start at {top['line']}).")
                    return
                else:
                    stack.pop()
            
            elif token in ['else', 'elseif', 'case', 'default', 'empty']:
                if not stack:
                    print(f"ERROR at Line {line_num}: Unexpected @{token}. Stack empty.")
                    return
                # Check parent
                top = stack[-1]
                # We can validate loosely
                pass

    if stack:
        print(f"ERROR at End of File: Unclosed directives.")
        for item in stack:
            print(f" - @{item['token']} at Line {item['line']}")
    else:
        print("Success: Directives balanced.")

if __name__ == "__main__":
    verify_blade(r'f:\laragon\www\saverspharma\suadmin\resources\views\admin\pages\sales\printInvoice.blade.php')
