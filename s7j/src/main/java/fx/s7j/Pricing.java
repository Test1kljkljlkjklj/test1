package fx.s7j;

public class Pricing {
    public static boolean refund(int days, String channel, String currency) {
        return days > 30 && channel.equals("web") && currency.equals("EUR");
    }
}
