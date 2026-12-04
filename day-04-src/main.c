#include <stdio.h>

int main(void) {
    int n;
    scanf("%d", &n);

    for (int clochette = 1; clochette <= n; clochette++) {
        printf("DING");

        if(clochette % 2 == 0) {
            printf("-DONG");
        }

        if(clochette % 4 == 0) {
            printf("-CLANG");
        }

        printf("\n");
    }

    return 0;
}