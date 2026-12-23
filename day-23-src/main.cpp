#include <iostream>
#include <fstream>
#include <nlohmann/json.hpp>
#include <algorithm>
#include <cctype>


using json = nlohmann::json;

//fonction permettant de retrouver les informations d'une entité à partir de son identifiant.
const nlohmann::json* trouverEntite(const nlohmann::json& memoire, const std::string& id) {
    for (const auto& entite : memoire["entities"]) {
        if (entite.value("id", "") == id) {
            return &entite;
        }
    }

    return nullptr;
}


int main(void) {
    std::ifstream fichier("memory.json");

    if(!fichier.is_open()) {
        std::cout << "Erreur: impossible d'ouvrir le fichier." << std::endl;
        return 1;
    }

    json memoire;

    try {
        fichier >> memoire;
    }
    catch (const json::parse_error& erreur) {
        std::cout << "Erreur JSON : " << erreur.what() << std::endl;
        return 1;
    }

    std::cout 
    << "Nombre d'objet : "
    << memoire["entities"].size() 
    << std::endl;

    int compteur = 0;
    int compteurFaiblesses = 0;
    size_t maxConnexions = 0;
    std::string nomEntite;
    std::string idEntite;

    for(const auto& entite : memoire["entities"]) {
        if(entite.value("type", "") == "ENTITY") {
            compteur++;

            if (entite.contains("links") && entite["links"].is_array()) {
                size_t connexion = entite["links"].size();
                
                if (connexion > maxConnexions) {
                    maxConnexions = connexion;
                    nomEntite = entite.value("name", "");
                    idEntite = entite.value("id", "");
                }
            }

            if (entite.contains("attributes") && entite["attributes"].is_object()) {
                const auto& attributs = entite["attributes"];

                if (attributs.value("weakness", false) == true) {

                    compteurFaiblesses++;

                    std::cout << "Faiblesse trouvée : " << entite.value("name", "") << " (ID : "  << entite.value("id", "") << ")" << std::endl;
                }
            }
        }

        std::string nom = entite.value("name", "");

        std::transform(nom.begin(), nom.end(), nom.begin(), [](unsigned char c) { return std::tolower(c); } );

        if (nom.find("flaw") != std::string::npos) {
            std::cout << "Faille potentiel trouver !" << std::endl;

            std::cout << "Nom : " << entite.value("name", "") << std::endl;
            std::cout << "ID : " << entite.value("id", "") << std::endl;
            std::cout << "Type : " << entite.value("type", "") << std::endl;

            if(entite.contains("attributes")) {
                std::cout << "Attribue : " << entite["attributes"].dump(4) << std::endl;
            }

            if(entite.contains("links") && entite["links"].is_array()) {
                std::cout << "\nEntites connectees a la faille : " << std::endl;
                
                for (const auto& lien : entite["links"]) {
                    if (!lien.is_string()) {
                        continue;
                    }

                    std::string id = lien.get<std::string>();

                    const auto* cible = trouverEntite(memoire, id);
                    
                    if (cible != nullptr) {
                        
                        std::cout << "ID : " << cible -> value("id", "") << std::endl;
                        std::cout << "Nom : " << cible -> value("name", "") << std::endl;
                        std::cout << "Attributs : " << cible -> value("attributes", nlohmann::json::object()).dump(4) << std::endl;


                    }
                }

                std::string idFaille = entite.value("id", "");

                std::cout << "\nEntites qui referencent la faille : " << std::endl;

                for (const auto& autre : memoire["entities"]) {

                    if (!autre.contains("links") || !autre["links"].is_array()) {
                        continue;
                    }

                    for (const auto& lien : autre["links"]) {
                        if (lien.is_string() && lien.get<std::string>() == idFaille) {
                            
                            std::cout << autre.value("name", "") << " (" << autre.value("id", "") << ")" << std::endl;
                        }
                    }
                }
            }


        }
    }




    std::cout << "Entite avec le plus de connexions : " << nomEntite << std::endl;
    std::cout << "ID : " << idEntite << std::endl;
    std::cout << "Nombre de connexions : " << maxConnexions << std::endl;

    std::cout << "Nombre d'entites ENTITY : " << compteur << std::endl;
    std::cout << "Nombre d'entites avec une faiblesse : " << compteurFaiblesses << std::endl;

    return 0;
}