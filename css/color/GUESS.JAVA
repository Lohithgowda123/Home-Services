import java.util.Scanner;

public class GuessTheNumber {
    public static void main(String[] args) {
        // Generate a random number between 1 and 100
        int secretNumber = (int) (Math.random() * 100) + 1;
        
        // Create a Scanner object to read user input
        Scanner scanner = new Scanner(System.in);
        
        // Start the game
        System.out.println("Welcome to the Guess the Number game!");
        System.out.println("I've picked a number between 1 and 100. Can you guess it?");
        
        // Keep track of the number of guesses
        int attempts = 0;
        
        // Start the guessing loop
        while (true) {
            System.out.print("Enter your guess: ");
            int guess = scanner.nextInt();
            attempts++;
            
            // Check if the guess is correct
            if (guess == secretNumber) {
                System.out.println("Congratulations! You've guessed the number " + secretNumber + " correctly in " + attempts + " attempts!");
                break;
            } else if (guess < secretNumber) {
                System.out.println("Too low! Try guessing higher.");
            } else {
                System.out.println("Too high! Try guessing lower.");
            }
        }
        
        // Close the scanner
        scanner.close();
    }
}
