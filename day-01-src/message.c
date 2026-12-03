#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <stddef.h>



int main(void) {
    FILE *f = fopen("message", "r");
    
    if(f == NULL) {
        printf("Erreur d'ouverture du ficher");
        return 1;
    }


    char ligne[9];
    unsigned char text[10000];
    int i = 0;

    while(i < (int) sizeof(text) - 1 && fscanf(f, "%8s", ligne) == 1) {
        text[i++] = (unsigned char)strtol(ligne, NULL, 2);
    }

    fclose(f);

    text[i] = '\0';
    printf("%s \n", text);

    return 0;
    
}