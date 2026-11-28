package fx.s7j;

public class Checkout {
    public boolean pay() {
        return Pricing.refund(31, "web");
    }
}
