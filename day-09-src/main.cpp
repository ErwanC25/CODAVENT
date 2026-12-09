#include <algorithm>
#include <array>
#include <fstream>
#include <iostream>
#include <sstream>
#include <string>

enum class State {
    Danger, Dormant, Ouverture, Reveil, Stable
};

State classify(int first, int second, int third) {
    if (first > 0 && third <= first - 6) {
        return State::Danger;
    }

    if (first == second && second == third) {
        return first <= 0 ? State::Dormant : State::Stable;
    }

    const bool increasing = first < second && second < third;

    if (increasing) {
        const int delta = std::max({first, second, third}) - std::min({first, second, third});
    
        return delta > 10 ? State::Ouverture : State::Reveil;
    }

    return State::Stable;
}

int main(void) {
    std::ifstream file("measures");

    if (!file) {
        std::cerr << "Impossible d'ouvrir le fichier measures\n";
        return 1;
    }

    constexpr std::array<const char*, 5> labels = {
        "DANGER", "DORMANT", "OUVERTURE", "REVEIL", "STABLE"
    };
    std::array<int, 5> counts{};

    std::string line;
    int lineNumber = 0;


    while (std::getline(file, line)) {
        ++lineNumber;

        if (line.find_first_not_of(" \t\r") == std::string::npos) {
            continue;
        }

        std::istringstream input(line);
        int first, second, third;
        std::string extra;

        if (!(input >> first >> second >> third) || input >> extra) {
            std::cerr << "ling invalide : " << lineNumber << '\n';
            return 1;
        }

        const auto state = classify(first, second, third);
        ++counts[static_cast<std::size_t>(state)];
    }

    for (std::size_t i = 0; i < labels.size(); ++i) {
        std::cout << labels[i] << ": " << counts[i] << '\n';
    }

    return 0;
}