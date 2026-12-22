#include <iostream>
#include <fstream>
#include <string>
#include <sstream>
#include <cmath>
#include <vector>
#include <optional>
#include <limits>

using Memoire = std::vector<std::optional<long long>>;

std::optional<long long> lireRef(long long numero, const std::vector<std::optional<long long>>& memoire) {
    if (numero <= 0 || numero > static_cast<long long>(memoire.size())) {
        return std::nullopt;
    }

    return memoire[numero -1];
}

std::optional<long long> lireValeur(std::istringstream& flux, const std::vector<std::optional<long long>>& memoire) {
     std::string element;

    if (!(flux >> element)) {
        return std::nullopt;
    }

    if (element == "#") {
        std::string texteNumero;

        if (!(flux >> texteNumero)) {
            return std::nullopt;
        }

        try {
            size_t position = 0;
            long long numero = std::stoll(texteNumero, &position);

            if (position != texteNumero.size()) {
                return std::nullopt;
            }

            return lireRef(numero, memoire);
        }
        catch (...) {
            return std::nullopt;
        }
    }

    try {
        size_t position = 0;
        long long valeur = std::stoll(element, &position);

        if (position != element.size()) {
            return std::nullopt;
        }

        return valeur;
    }
    catch (...) {
        return std::nullopt;
    }
}

std::optional<long long> calculer( const std::string& operateur, long long valeur) {
    const long long min = std::numeric_limits<long long>::min();
    const long long max = std::numeric_limits<long long>::max();

    if (operateur == "@") {
        if (valeur > (max - 1) / 3 || valeur < min / 3) {
            return std::nullopt;
        }

        return valeur * 3 + 1;
    }

    if (operateur == "!") {
        if (valeur < -max || valeur > -(min + 7)) {
            return std::nullopt;
        }

        return -valeur - 7;
    }

    if (operateur == "?") {
        if (valeur % 2 == 0) {
            return valeur / 2;
        }

        if (valeur > max / 5 || valeur < min / 5) {
            return std::nullopt;
        }

        return valeur * 5;
    }

    if (operateur == "~") {
        if (valeur < 0) {
            return std::nullopt;
        }

        long long racine = static_cast<long long>(std::sqrt(valeur));

        while (racine > 0 && racine > valeur / racine) {
            --racine;
        }

        while ((racine + 1) <= valeur / (racine + 1)) {
            ++racine;
        }

        return racine;
    }

    return std::nullopt;
}

std::optional<long long> fusion(long long a, long long b) {
    const long long max = std::numeric_limits<long long>::max();

    if (a > 3037000499LL || a < -3037000499LL ||
        b > 3037000499LL || b < -3037000499LL) {
        return std::nullopt;
    }

    long long carreA = a * a;
    long long carreB = b * b;

    if (carreA > max - carreB) {
        return std::nullopt;
    }

    return carreA + carreB;
}

int main() {
    std::ifstream fichier("memory");

    if (!fichier.is_open()) {
        std::cout << "Error : imposible d'ouvrire le fichier." << std::endl;
        return 1;
    }

    Memoire memoire;
    std::string ligne;

    // Somme sur 128 bits pour eviter les depassements
    __int128 somme = 0;

    while (std::getline(fichier, ligne)) {
        std::istringstream flux(ligne);
        std::string premier;

        std::optional<long long> resultat = std::nullopt;

        if (flux >> premier) {

            if (premier == "@" || premier == "!" ||
                premier == "?" || premier == "~") {

                auto valeur = lireValeur(flux, memoire);

                if (valeur.has_value()) {
                    resultat = calculer(premier, valeur.value());
                }
            }
            else {
                // Recommencer la lecture pour les autres formats
                flux.clear();
                flux.seekg(0);

                auto valeur1 = lireValeur(flux, memoire);

                if (valeur1.has_value()) {
                    std::string operateur;

                    if (flux >> operateur) {
                        if (operateur == "&") {
                            auto valeur2 = lireValeur(flux, memoire);

                            if (valeur2.has_value()) {
                                resultat = fusion(
                                    valeur1.value(),
                                    valeur2.value()
                                );
                            }
                        }
                    }
                    else {
                        // Une reference seule : # numero
                        if (premier == "#") {
                            resultat = valeur1;
                        }
                    }
                }
            }

            // Refuser les elements supplementaires
            std::string supplement;

            if (flux >> supplement) {
                resultat = std::nullopt;
            }
        }

        // Chaque ligne conserve sa position dans la memoire
        memoire.push_back(resultat);

        if (resultat.has_value()) {
            somme += resultat.value();

            std::cout << "Ligne " << memoire.size()
                      << " : " << resultat.value()
                      << std::endl;
        }
        else {
            std::cout << "Ligne " << memoire.size()
                      << " : invalide"
                      << std::endl;
        }
    }

    // Afficher la somme (conversion de __int128 en texte)
    if (somme == 0) {
        std::cout << "TOTAL = 0" << std::endl;
    }
    else {
        bool negatif = somme < 0;

        unsigned __int128 nombre;

        if (negatif) {
            nombre = static_cast<unsigned __int128>(-(somme + 1)) + 1;
        }
        else {
            nombre = static_cast<unsigned __int128>(somme);
        }

        std::string texte;

        while (nombre > 0) {
            texte = char('0' + nombre % 10) + texte;
            nombre /= 10;
        }

        if (negatif) {
            texte = "-" + texte;
        }

        std::cout << "TOTAL = " << texte << std::endl;
    }

    return 0;
}