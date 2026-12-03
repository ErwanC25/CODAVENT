def dechiffrage(file):
    with open(file, 'r', encoding='latin-1') as f:
        content = f.read()
        liste = content.split()

    octets = bytearray()

    for binaire in liste:
        octets.append(int(binaire, 2))
    resultat = octets.decode("utf-8")
    
    return resultat

print(dechiffrage("message"))