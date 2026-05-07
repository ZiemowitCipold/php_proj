

tab=[10,9,8,7,6,5,4,3,2,1,0]
def bublle_sort(tab):
    n=len(tab)
    wynik=tab
    for a in range(0,n):
        for i in range(0,n-a-1):
            if wynik[i]>wynik[i + 1]:
                wynik[i],wynik[i+1]=wynik[i+1],wynik[i]
    return  wynik

def selection_sort(tab):
    n = len(tab)

    for a in range(0,n):
        max=tab[0]
        j = 0
        for i in range(0,n-a):
            if tab[i]>tab[j]:
                j=i
        tab[n-a-1],tab[j]=tab[j],tab[n-a-1]
    return tab
def insertion_sort(tab):
    n = len(tab)
    wynik=[]
    for i in range(n):
        wynik[i] = tab[i]


    return wynik
#print(selection_sort(tab))
def insertionSort(arr):
    n = len(arr)
    wynik=arr
    if n <= 1:
        return arr
    for i in range(1, n):
        key = wynik[i]
        j = i - 1
        while j >= 0 and key < wynik[j]:
            wynik[j + 1] = wynik[j]
            j -= 1
        wynik[j + 1] = key
    return wynik


