from s3.pricing import refund_s3


def pay():
    return refund_s3(31, 'web')
