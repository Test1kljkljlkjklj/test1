def refund_s4(days, channel, currency):
    return days > 30 and channel == 'web' and currency == 'EUR'
