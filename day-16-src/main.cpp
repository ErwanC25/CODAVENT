#include <fstream>
#include <iostream>
#include <string>
#include <map>

int main(void) {
    std::ifstream fichier("message.txt");

    if (!fichier) {
        std::cerr << "Impossible d'ouvrir le fichier\n";
        return 1;
    }

    std::string message;
    std::string morceau;

    while (fichier >> morceau) {
        message += morceau;
    }
    
    std::map<std::string, char> alphabet = {
        {"*~",   'A'},
        {"~***", 'B'},
        {"~*~*", 'C'},
        {"~**",  'D'},
        {"*",    'E'},
        {"**~*", 'F'},
        {"~~*",  'G'},
        {"****", 'H'},
        {"**",   'I'},
        {"*~~~", 'J'},
        {"~*~",  'K'},
        {"*~**", 'L'},
        {"~~",   'M'},
        {"~*",   'N'},
        {"~~~",  'O'},
        {"*~~*", 'P'},
        {"~~*~", 'Q'},
        {"*~*",  'R'},
        {"***",  'S'},
        {"~",    'T'},
        {"**~",  'U'},
        {"***~", 'V'},
        {"*~~",  'W'},
        {"~**~", 'X'},
        {"~*~~", 'Y'},
        {"~~**", 'Z'}
    };

    std::string code;

    for (std::size_t i = 0; i < message.size(); ++i) {
        char symbole = message[i];

        if(symbole == '*' || symbole == '~') {
            code += symbole;
        } else if (symbole == '/') {
            if (!code.empty()) {
                auto lettre = alphabet.find(code);

                if(lettre != alphabet.end()) {
                    std::cout << lettre -> second;
                } else {
                    std::cout << '?';
                }

                code.clear();
            }
            if(i + 1 < message.size() && message[i + 1] == '/') {
                std::cout << ' ';
                ++i;
            }
        } 
    }

    std::cout << '\n';

    return 0;
}
