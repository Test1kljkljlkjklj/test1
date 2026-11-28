from s2.pricing import refund_s2


def pay():
    return refund_s2(31, 'web', 'EUR')
