/* #include<stdio.h>
int main(){
    int arr[5]={2,5,3,8,9};
    int sum=0;
    for(int i=0;i<5;i++){
        sum+=arr[i];
    }
    printf("total sum:%d",sum);
} */

/* #include<stdio.h>
int main(){
    int arr[5]={5,15,28,3,6};
    int max=arr[0];
    for(int i=0;i<5;i++){
       if(arr[i]>max){
        max=arr[i];
       }
    }
    printf("Maximum value is:%d",max);
} */

/* #include<stdio.h>
int main(){
    int a[5]={2,6,8,9,10};
    int count=0;
    for(int i=0;i<5;i++){
        if(a[i]%2==0){
         count++;
        }
    }
    printf("the number is:%d",count);
} */

/* #include<stdio.h>
int main(){
    int a[10]={2,4,5,8,9,12,16,3,6,18};
    int count=0;
    for(int i=0;i<10;i++){
        if(a[i]%2!=0){
            count++;
        }
    }
    printf("the total odd is:%d",count);
} */

/*  #include<stdio.h>
 int main(){
    int a[5]={1,3,2,4,0};
    int value=5;
    int count=0;
    for(int i=0;i<5;i++){
        for(int j=i+1;j<5;j++){
            if(a[i]+a[j]==value){
                count++;
            }
        }
    }
    printf("the count of pairs is%d",count);
 } */

/* #include <stdio.h>
int main()
{
   int a[5]={2,5,1,4,3};
   int b[5];
   int j=0;
   for(int i=4;i>=0;i--){
     b[j]=a[i];
     j++;
   }
   for(int i=0;i<5;i++){
    printf("%d",b[i]);
   }
}
 */

 