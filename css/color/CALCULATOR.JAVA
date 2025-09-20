import java.util.Scanner;

public class BasicCalculator {
    public static void main(String[] args) {
        Scanner scanner = new Scanner(System.in);
        double num1, num2;
        char operator;
        
        System.out.println("Welcome to Basic Calculator!");
        
        while (true) {
            System.out.print("Enter first number: ");
            num1 = scanner.nextDouble();
            
            System.out.print("Enter operator (+, -, *, /): ");
            operator = scanner.next().charAt(0);
            
            System.out.print("Enter second number: ");
            num2 = scanner.nextDouble();
            
            double result;
            switch (operator) {
                case '+':
                    result = num1 + num2;
                    System.out.println("Result: " + result);
                    break;
                case '-':
                    result = num1 - num2;
                    System.out.println("Result: " + result);
                    break;
                case '*':
                    result = num1 * num2;
                    System.out.println("Result: " + result);
                    break;
                case '/':
                    if (num2 != 0) {
                        result = num1 / num2;
                        System.out.println("Result: " + result);
                    } else {
                        System.out.println("Error! Division by zero.");
                    }
                    break;
                default:
                    System.out.println("Invalid operator!");
            }
            
            System.out.print("Do you want to perform another calculation? (yes/no): ");
            String choice = scanner.next();
            if (!choice.equalsIgnoreCase("yes")) {
                break;
            }
        }
        
        System.out.println("Thank you for using Basic Calculator!");
        scanner.close();
    }
}
